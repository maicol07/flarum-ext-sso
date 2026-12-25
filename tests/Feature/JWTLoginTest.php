<?php

use Flarum\User\Event\Registered;
use Flarum\User\User;
use Illuminate\Contracts\Events\Dispatcher;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Hmac\Sha384;
use Lcobucci\JWT\Signer\Hmac\Sha512;
use Lcobucci\JWT\Signer\Key\InMemory;
use Psr\Http\Message\ResponseInterface;

const SIGNER_KEY = 'a-test-signer-key-long-enough-for-every-hmac-algorithm-used-here';

beforeEach(function () {
    $this->extension('maicol07-sso');
    $this->setting('maicol07-sso.jwt_iss', 'sso.example.com');
    $this->setting('maicol07-sso.jwt_signer_key', SIGNER_KEY);
    $this->prepareDatabase([User::class => [$this->normalUser()]]);

    $this->login = fn (string $jwt): ResponseInterface => $this->send(
        $this->request('GET', '/api/sso/jwt')->withHeader('Authorization', "Bearer $jwt")
    );
});

/** @param array<string, mixed> $user */
function jwt(
    array $user = ['id' => 2],
    ?bool $remember = false,
    string $issuer = 'sso.example.com',
    string $audience = 'http://localhost',
    ?string $expiry = '+1 hour',
    string $key = SIGNER_KEY,
    Signer $signer = new Sha256(),
): string {
    $config = Configuration::forSymmetricSigner($signer, InMemory::plainText($key));

    $builder = $config->builder()
        ->issuedBy($issuer)
        ->permittedFor($audience)
        ->issuedAt(new DateTimeImmutable('-2 hours'))
        ->withClaim('user', $user);
    if ($expiry !== null) {
        $builder = $builder->expiresAt(new DateTimeImmutable($expiry));
    }
    if ($remember !== null) {
        $builder = $builder->withClaim('remember', $remember);
    }

    return $builder->getToken($config->signer(), $config->signingKey())->toString();
}

it('logs in an existing user', function (array $user) {
    $response = ($this->login)(jwt($user));
    $body = json_decode((string) $response->getBody(), true);

    expect($response->getStatusCode())->toBe(200)
        ->and(array_keys($body))->toBe(['token', 'userId'])
        ->and($body['userId'])->toBe(2);
})->with([
    'by id' => [['id' => 2]],
    'by email' => [['id' => 999, 'attributes' => ['email' => 'normal@machine.local', 'username' => 'other']]],
    'by username' => [['id' => 999, 'attributes' => ['username' => 'normal']]],
    'by id with a changed email' => [['id' => 2, 'attributes' => ['email' => 'new@machine.local', 'username' => 'normal']]],
    'by email with the id of another user' => [['id' => 1, 'attributes' => ['email' => 'normal@machine.local', 'username' => 'normal']]],
    'by email without id' => [['id' => null, 'attributes' => ['email' => 'normal@machine.local']]],
]);

it('generates the token type requested by the remember claim', function (?bool $remember, string $type) {
    $body = json_decode((string) ($this->login)(jwt(remember: $remember))->getBody(), true);

    expect($this->database()->table('access_tokens')->where('token', $body['token'])->value('type'))->toBe($type);
})->with([
    [null, 'session'],
    [false, 'session'],
    [true, 'session_remember'],
]);

it('creates an unknown user with a confirmed email', function () {
    $registered = 0;
    $this->app()->getContainer()->make(Dispatcher::class)->listen(Registered::class, function () use (&$registered) {
        $registered++;
    });
    $response = ($this->login)(jwt(['id' => 999, 'attributes' => [
        'username' => 'newcomer',
        'email' => 'newcomer@machine.local',
        'avatarUrl' => 'https://cdn.example.com/a.png?sz=50',
    ]]));
    $user = $this->database()->table('users')->where('username', 'newcomer')->first();

    expect($response->getStatusCode())->toBe(200)
        ->and(json_decode((string) $response->getBody(), true)['userId'])->toBe($user->id)
        ->and($registered)->toBe(1)
        ->and($user->email)->toBe('newcomer@machine.local')
        ->and((bool) $user->is_email_confirmed)->toBeTrue()
        ->and($user->password)->not->toBeEmpty()
        ->and($user->joined_at)->not->toBeNull();
});

it('refuses to create a user with a taken username', function () {
    $response = ($this->login)(jwt(['id' => 999, 'attributes' => ['username' => 'normal', 'email' => 'other@machine.local']]));

    expect($response->getStatusCode())->toBe(422)
        ->and((string) $response->getBody())->toContain('The username is already taken')
        ->and($this->database()->table('access_tokens')->count())->toBe(0);
});

it('strips the sizing params from the avatar URL', function (string $avatar, string $stored) {
    ($this->login)(jwt(['id' => 2, 'attributes' => ['avatarUrl' => $avatar]]));

    expect($this->database()->table('users')->where('id', 2)->value('avatar_url'))->toBe($stored);
})->with([
    ['https://cdn.example.com/a.png?sz=50', 'https://cdn.example.com/a.png'],
    ['https://cdn.example.com/a.png?v=1', 'https://cdn.example.com/a.png?v=1'],
]);

it('keeps the avatar when the token has none', function () {
    $this->prepareDatabase([User::class => [['id' => 3, 'username' => 'pictured', 'email' => 'pictured@machine.local', 'avatar_url' => 'a.webp']]]);
    ($this->login)(jwt(['id' => 3]));

    expect($this->database()->table('users')->where('id', 3)->value('avatar_url'))->toBe('a.webp');
});

it('supports the configured signing algorithm', function (string $algorithm, Signer $signer) {
    $this->setting('maicol07-sso.jwt_signing_algorithm', $algorithm);

    expect(($this->login)(jwt(signer: $signer))->getStatusCode())->toBe(200);
})->with([
    ['Sha256', new Sha256()],
    ['Sha384', new Sha384()],
    ['Sha512', new Sha512()],
]);

it('rejects an invalid token', function (string $jwt) {
    expect(($this->login)($jwt)->getStatusCode())->toBe(403)
        ->and($this->database()->table('access_tokens')->count())->toBe(0);
})->with([
    'wrong key' => fn () => jwt(key: strrev(SIGNER_KEY)),
    'wrong algorithm' => fn () => jwt(signer: new Sha512()),
    'wrong issuer' => fn () => jwt(issuer: 'evil.example.com'),
    'wrong audience' => fn () => jwt(audience: 'http://other.example.com'),
    'expired' => fn () => jwt(expiry: '-1 hour'),
    'without expiration' => fn () => jwt(expiry: null),
]);

it('denies every token until the JWT settings are set', function (string $setting) {
    $jwt = jwt();
    $this->setting($setting, '');

    expect(($this->login)($jwt)->getStatusCode())->toBe(403);
})->with(['maicol07-sso.jwt_iss', 'maicol07-sso.jwt_signer_key']);

it('answers 400 without a usable JWT', function (?string $header) {
    $request = $this->request('GET', '/api/sso/jwt');
    $response = $this->send($header === null ? $request : $request->withHeader('Authorization', $header));

    expect($response->getStatusCode())->toBe(400);
})->with([
    'no header' => [null],
    'not a JWT' => ['Bearer nope'],
    'malformed JWT' => ['Bearer a.b.c'],
    'no user' => fn () => 'Bearer ' . jwt([]),
    'unknown user without email' => fn () => 'Bearer ' . jwt(['attributes' => ['username' => 'newcomer']]),
]);
