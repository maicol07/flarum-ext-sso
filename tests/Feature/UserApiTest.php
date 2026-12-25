<?php

use Flarum\User\User;
use Psr\Http\Message\ResponseInterface;

beforeEach(function () {
    $this->extension('maicol07-sso');
    $this->prepareDatabase([User::class => [$this->normalUser()]]);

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
