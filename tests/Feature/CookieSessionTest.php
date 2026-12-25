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

it('logs a user out on the logout cookie', function () {
    $request = $this->request('GET', '/all?sort=top', ['authenticatedAs' => 2]);
    $response = $this->send($request->withCookieParams($request->getCookieParams() + ['sso_logout' => '1']));

    expect($response->getStatusCode())->toBe(302)
        ->and($response->getHeaderLine('Location'))->toBe('http://localhost/all?sort=top')
        ->and(implode($response->getHeader('Set-Cookie')))->toContain('flarum_remember=;')
        ->and($this->database()->table('access_tokens')->count())->toBe(0);
});

it('lets a guest browse with the logout cookie', function () {
    $response = $this->send($this->request('GET', '/')->withCookieParams(['sso_logout' => '1']));

    expect($response->getStatusCode())->toBe(200);
});

it('redirects the Flarum logout', function (array $settings, string $location) {
    foreach ($settings as $key => $value) {
        $this->setting("maicol07-sso.$key", $value);
    }
    $response = $this->send($this->request('POST', '/logout', ['authenticatedAs' => 2]));

    expect($response->getStatusCode())->toBe(302)
        ->and(rtrim($response->getHeaderLine('Location'), '/'))->toBe($location)
        ->and(implode($response->getHeader('Set-Cookie')))->toContain('flarum_remember=;')
        ->and($this->database()->table('access_tokens')->count())->toBe(0);
})->with([
    'to the logout URL' => [['logout_url' => 'https://example.com/logout'], 'https://example.com/logout'],
    'to the forum without logout URL' => [[], 'http://localhost'],
    'to the forum in provider mode' => [['logout_url' => 'https://example.com/logout', 'provider_mode' => '1'], 'http://localhost'],
]);
