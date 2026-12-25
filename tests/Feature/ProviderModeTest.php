<?php

use Maicol07\SSO\Listener\ProviderModeListener;

beforeEach(function () {
    $this->extension('maicol07-sso');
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
