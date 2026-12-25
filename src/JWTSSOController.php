<?php

namespace Maicol07\SSO;

use DateTimeZone;
use Flarum\Extension\ExtensionManager;
use Flarum\Foundation\Config;
use Flarum\Foundation\DispatchEventsTrait;
use Flarum\Foundation\ValidationException;
use Flarum\Http\Exception\InvalidParameterException;
use Flarum\Http\RememberAccessToken;
use Flarum\Http\SessionAccessToken;
use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\User\Exception\PermissionDeniedException;
use Flarum\User\User;
use Flarum\User\UserRepository;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laminas\Diactoros\Response\JsonResponse;
use Lcobucci\Clock\SystemClock;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Exception as JWTException;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Hmac\Sha384;
use Lcobucci\JWT\Signer\Hmac\Sha512;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Validation\Constraint\IssuedBy;
use Lcobucci\JWT\Validation\Constraint\LooseValidAt;
use Lcobucci\JWT\Validation\Constraint\PermittedFor;
use Lcobucci\JWT\Validation\Constraint\SignedWith;
use Lcobucci\JWT\Validation\RequiredConstraintsViolated;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface;

class JWTSSOController implements RequestHandlerInterface
{
    use DispatchEventsTrait;

    private readonly string $site_url;
    private readonly string $iss;
    private readonly string $signing_algorithm;
    private readonly string $signer_key;

    public function __construct(
        private readonly UserRepository              $users,
        private readonly ExtensionManager            $extensions,
        protected Dispatcher $events,
        Config $config,
        SettingsRepositoryInterface $settings
    )
    {
        $this->site_url = $config['url'];
        $this->iss = $settings->get('maicol07-sso.jwt_iss') ?? '';
        $this->signing_algorithm = $settings->get('maicol07-sso.jwt_signing_algorithm') ?? 'Sha256';
        $this->signer_key = $settings->get('maicol07-sso.jwt_signer_key') ?? '';
    }

    /**
     *
     * @throws InvalidParameterException|PermissionDeniedException|ValidationException|\DateInvalidTimeZoneException
     *
     * @noinspection RegExpRedundantEscape
     */
    final public function handle(Request $request): ResponseInterface
    {
        if ($this->iss === '' || $this->signer_key === '') {
            throw new PermissionDeniedException('The JWT issuer and signer key are not set');
        }

        // Get token
        $headers = $request->getHeader('Authorization');
        if (empty($headers)) {
            throw new InvalidParameterException("No Authorization header was set");
        }

        $header = preg_grep('/^Bearer\s[A-Za-z0-9\-_\=]+\.[A-Za-z0-9\-_\=]+\.?[A-Za-z0-9\-_.+\/\=]*$/', explode(', ', $headers[0]));
        if (empty($header)) {
            throw new InvalidParameterException("No JWT found in Authorization headers");
        }

        $jwt = Str::after(current($header), 'Bearer ');
        $signing_algorithm = match ($this->signing_algorithm) {
            'Sha256' => new Sha256(),
            'Sha384' => new Sha384(),
            'Sha512' => new Sha512(),
            default => null
        };
        $config = Configuration::forSymmetricSigner($signing_algorithm, InMemory::plainText($this->signer_key));
        try {
            $jwt = $config->parser()->parse($jwt);
        } catch (JWTException $e) {
            throw new InvalidParameterException('Malformed JWT', previous: $e);
        }

        // Check if token is signed correctly
        if (!$config->validator()->validate($jwt, new SignedWith($config->signer(), $config->signingKey()))) {
            throw new PermissionDeniedException('Signature key does not correspond to the one on the token!');
        }

        $clock = new SystemClock(new DateTimeZone(date_default_timezone_get()));

        // Set validators
        $config = $config->withValidationConstraints(
            new IssuedBy($this->iss),
            new PermittedFor($this->site_url),
            new LooseValidAt($clock)
        );

        try {
            $config->validator()->assert($jwt, ...$config->validationConstraints());
        } catch (RequiredConstraintsViolated $e) {
            throw new PermissionDeniedException(implode(',', $e->violations()));
        }

        if (!$jwt->claims()->has('exp')) {
            throw new PermissionDeniedException('The token has no expiration');
        }

        $jwt_user = $jwt->claims()->get('user');
        $email = Arr::get($jwt_user, 'attributes.email');
        $username = Arr::get($jwt_user, 'attributes.username');

        // remove any sizing params
        $avatar = Arr::get($jwt_user, 'attributes.avatarUrl');
        $sizing_position = strpos((string) $avatar, '?sz=');
        if ($sizing_position) {
            $avatar = substr((string) $avatar, 0, $sizing_position);
        }

        $user = $this->findUser(Arr::get($jwt_user, 'id'), $email, $username);

        if (!$user instanceof User) {
            if (empty($email) || empty($username)) {
                throw new InvalidParameterException('The JWT must contain the email and the username of the new user');
            }

            if ($this->users->query()->where('username', $username)->exists()) {
                throw new ValidationException(['username' => 'The username is already taken by a user with another email']);
            }

            // User is already activated since the isEmailConfirmed attribute has been set to true
            $user = new User();
            $user->username = $username;
            if ($this->extensions->isEnabled('flarum-nicknames')) {
                $user->nickname = $username;
            }
            $user->email = $email;
            $user->password = Str::random(20);
            $user->is_email_confirmed = true;
            $user->joined_at = Carbon::now();
        }

        if (!empty($avatar) && $avatar !== $user->getRawOriginal('avatar_url')) {
            $user->changeAvatarPath($avatar);
        }
        $user->save();
        $this->dispatchEventsFor($user);

        $token = $this->getToken($user, (bool) $jwt->claims()->get('remember', false));

        return new JsonResponse([
            'token' => $token,
            'userId' => $user->id
        ]);
    }

    /**
     * The issuer may send its own user id instead of the Flarum one, so an id is trusted only if the email or the
     * username match too (or if there is nothing else to match).
     */
    private function findUser(int|string|null $id, ?string $email, ?string $username): ?User
    {
        $user = $id === null ? null : $this->users->query()->find($id);
        $identification = $email ?? $username;

        if ($identification === null
            || ($user !== null && $email !== null && strcasecmp($user->email, $email) === 0)
            || ($user !== null && $username !== null && strcasecmp($user->username, $username) === 0)
        ) {
            return $user;
        }

        return $this->users->findByIdentification($identification);
    }

    private function getToken(User $user, bool $remember = false): string
    {
        $token = $remember ? RememberAccessToken::generate($user->id) : SessionAccessToken::generate($user->id);
        $token->save();

        return $token->token;
    }
}
