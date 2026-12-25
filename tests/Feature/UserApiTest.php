<?php

use Flarum\User\User;
use Psr\Http\Message\ResponseInterface;

beforeEach(function () {
    $this->extension('maicol07-sso');
    $this->prepareDatabase([User::class => [$this->normalUser() + ['avatar_url' => null]]]);

    $this->signUp = fn (array $options = []): ResponseInterface => $this->send($this->request('POST', '/api/users', $options + [
        'json' => ['data' => ['type' => 'users', 'attributes' => [
            'username' => 'newcomer',
            'email' => 'newcomer@machine.local',
            'password' => 'too-obscure',
        ]]],
    ])->withAttribute('bypassCsrfToken', true));
});

it('activates only the users created by an admin', function (array $options, bool $activated) {
    $response = ($this->signUp)($options);

    expect($response->getStatusCode())->toBe(201)
        ->and((bool) $this->database()->table('users')->where('username', 'newcomer')->value('is_email_confirmed'))->toBe($activated);
})->with([
    'SSO' => [['authenticatedAs' => 1], true],
    'own signup' => [[], false],
]);

it('lets only the admins set the avatar URL', function (int $actor, ?string $url, int $status, ?string $stored) {
    $response = $this->send($this->request('PATCH', '/api/users/2', [
        'authenticatedAs' => $actor,
        'json' => ['data' => ['type' => 'users', 'id' => '2', 'attributes' => ['avatarUrl' => $url]]],
    ]));

    expect($response->getStatusCode())->toBe($status)
        ->and($this->database()->table('users')->where('id', 2)->value('avatar_url'))->toBe($stored);
})->with([
    'admin' => [1, 'https://cdn.example.com/a.png', 200, 'https://cdn.example.com/a.png'],
    'admin without avatar' => [1, null, 200, null],
    'not a web URL' => [1, 'file:///etc/passwd', 422, null],
    'user' => [2, 'https://cdn.example.com/a.png', 403, null],
]);
