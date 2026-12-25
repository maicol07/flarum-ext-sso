<?php

use Flarum\Http\SessionAccessToken;
use Flarum\User\User;

beforeEach(function () {
    $this->extension('maicol07-sso');
    $this->setting('maicol07-sso.cookies_prefix', 'sso');
    $this->prepareDatabase([User::class => [$this->normalUser()]]);
});

it('logs a guest in from the SSO cookie', function () {
    $this->app();
    $token = SessionAccessToken::generate(2);
    $token->save();
    $response = $this->send($this->request('GET', '/all?sort=top')->withCookieParams(['sso_token' => $token->token]));

    expect($response->getStatusCode())->toBe(302)
        ->and($response->getHeaderLine('Location'))->toBe('http://localhost/all?sort=top');
});

it('ignores an invalid SSO cookie', function () {
    $response = $this->send($this->request('GET', '/')->withCookieParams(['sso_token' => 'invalid']));

    expect($response->getStatusCode())->toBe(200);
});

it('sends a logged in user to the logout page on the logout cookie', function () {
    $request = $this->request('GET', '/', ['authenticatedAs' => 2]);
    $response = $this->send($request->withCookieParams($request->getCookieParams() + ['sso_logout' => '1']));

    expect($response->getStatusCode())->toBe(302)
        ->and($response->getHeaderLine('Location'))->toMatch('#^http://localhost/logout\?token=\w+&redirect=false&path=/$#');
});
