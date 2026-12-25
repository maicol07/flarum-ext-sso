<?php

use Flarum\Settings\SettingsRepositoryInterface;

beforeEach(function () {
    $this->extension('maicol07-sso');
    $this->repository = fn (): SettingsRepositoryInterface => $this->app()->getContainer()->make(SettingsRepositoryInterface::class);
});

it('migrates the legacy button settings on boot', function (?string $legacy, string $migrated) {
    $this->setting('maicol07-sso.disable_login_btn', '1');
    if ($legacy !== null) {
        $this->setting('maicol07-sso.disable_signup_btn', $legacy);
    }
    $settings = ($this->repository)();

    expect($settings->get('maicol07-sso.remove_login_btn'))->toBe('1')
        ->and($settings->get('maicol07-sso.remove_signup_btn'))->toBe($migrated)
        ->and($settings->get('maicol07-sso.disable_login_btn'))->toBeNull()
        ->and($settings->get('maicol07-sso.disable_signup_btn'))->toBeNull();
})->with([
    ['1', '1'],
    ['0', '0'],
    [null, '0'],
]);

it('leaves the button settings alone without legacy ones', function () {
    expect(($this->repository)()->get('maicol07-sso.remove_login_btn'))->toBeNull();
});

it('defaults the cookies prefix without overriding it', function (?string $prefix, string $expected) {
    if ($prefix !== null) {
        $this->setting('maicol07-sso.cookies_prefix', $prefix);
    }

    expect(($this->repository)()->get('maicol07-sso.cookies_prefix'))->toBe($expected);
})->with([
    [null, 'flarum'],
    ['custom', 'custom'],
]);
