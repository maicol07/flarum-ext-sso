<?php

use Flarum\Foundation\Config;
use Flarum\Http\SessionAccessToken;
use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\User\Event\LoggedIn;
use Flarum\User\Event\Saving;
use Flarum\User\User;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use Maicol07\Flarum\Api\Client;
use Maicol07\SSO\Flarum;
use Maicol07\SSO\Listener\ProviderModeListener;

beforeEach(function () {
    $this->extension('maicol07-sso');
    $this->prepareDatabase([User::class => [$this->normalUser() + ['avatar_url' => null]]]);

    // A listener with one client forum, answering with the given responses. The requests are logged in $this->requests.
    $this->requests = [];
    $this->listener = function (Response ...$responses): ProviderModeListener {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($this->requests));
        $client = new Flarum(['url' => 'https://client.example.com', 'root_domain' => '.example.com', 'password_token' => 'secret']);
        $client->api = new Client($client->url, ['token' => 'key'], ['handler' => $stack]);
        $container = $this->app()->getContainer();

        return new readonly class($container->make(SettingsRepositoryInterface::class), $container->make(Config::class), $client) extends ProviderModeListener {
            public function __construct(SettingsRepositoryInterface $settings, Config $config, private Flarum $client)
            {
                parent::__construct($settings, $config);
            }

            protected function getClients(array $options = []): array
            {
                return [$this->client];
            }
        };
    };
    $this->sent = fn (string $method, string $path): array => array_values(array_map(
        fn (array $entry): array => json_decode((string) $entry['request']->getBody(), true),
        array_filter($this->requests, fn (array $entry): bool => $entry['request']->getMethod() === $method
            && $entry['request']->getUri()->getPath() === $path)
    ));
    // The clients are only observable through HTTP calls to the other forums.
    $this->clients = fn (): array => (new ReflectionMethod(ProviderModeListener::class, 'getClients'))
        ->invoke($this->app()->getContainer()->make(ProviderModeListener::class));
});

it('has no clients outside provider mode', function () {
    $this->setting('maicol07-sso.client1_url', 'https://client.example.com');

    expect(($this->clients)())->toBe([]);
});

it('builds a client for each configured forum', function () {
    $this->config('url', 'https://forum.example.com');
    $this->setting('maicol07-sso.provider_mode', '1');
    $this->setting('maicol07-sso.client1_url', 'https://client.example.com');
    $this->setting('maicol07-sso.client1_name', 'first');
    $this->setting('maicol07-sso.client1_password_token', 'secret');
    $this->setting('maicol07-sso.client1_verify_ssl', '1');
    $this->setting('maicol07-sso.client2_url', 'https://client.other.org');
    // Not reached: the numbering has a gap
    $this->setting('maicol07-sso.client4_url', 'https://client4.example.com');
    [$sibling, $foreign] = $clients = ($this->clients)();

    expect($clients)->toHaveCount(2)
        ->and($sibling->url)->toBe('https://client.example.com')
        ->and($sibling->root_domain)->toBe('.example.com')
        ->and($sibling->cookies_prefix)->toBe('first')
        ->and($sibling->password_token)->toBe('secret')
        ->and($sibling->verify)->toBeTrue()
        ->and($foreign->root_domain)->toBe('forum.example.com')
        ->and($foreign->cookies_prefix)->toBe('https://client.other.org')
        ->and($foreign->verify)->toBeFalse();
});

/** @param array<mixed> $data */
function clientResponse(array $data, int $status = 200): Response
{
    return new Response($status, ['Content-Type' => 'application/vnd.api+json'], json_encode($data));
}

it('sends only the changed attributes to the clients', function () {
    $user = ['data' => ['type' => 'users', 'id' => '7', 'attributes' => ['username' => 'normal']]];
    $listener = ($this->listener)(clientResponse($user), clientResponse($user), clientResponse(['data' => []]), clientResponse($user));
    $user = User::find(2);
    $user->rename('renamed');
    $listener->updateUserInClients(new Saving($user, $user, ['type' => 'users', 'attributes' => ['username' => 'renamed']]));

    expect($this->requests[0]['request']->getUri()->getPath())->toBe('/api/users/normal')
        ->and(($this->sent)('PATCH', '/api/users/7')[0]['data']['attributes'])->toBe(['username' => 'renamed']);
});

it('does not call the clients without changes to send', function () {
    $listener = ($this->listener)();
    $user = User::find(2);
    $listener->updateUserInClients(new Saving($user, $user, ['attributes' => ['preferences' => []]]));
    $newcomer = new User();
    $newcomer->username = 'newcomer';
    $listener->updateUserInClients(new Saving($newcomer, $user, []));

    expect($this->requests)->toBe([]);
});

it('signs an unknown user up in the clients with valid attributes', function () {
    $listener = ($this->listener)(
        new Response(404),
        new Response(401),
        new Response(404),
        clientResponse(['data' => ['type' => 'users', 'id' => '7', 'attributes' => ['username' => 'normal']]], 201),
        clientResponse(['token' => 'token', 'userId' => 7]),
    );
    $user = User::find(2);
    $listener->loginClients(new LoggedIn($user, SessionAccessToken::generate(2)));

    expect(($this->sent)('POST', '/api/users')[0]['data']['attributes'])->toBe([
        'username' => 'normal',
        'email' => 'normal@machine.local',
        'password' => $user->password,
    ]);
});
