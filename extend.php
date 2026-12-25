<?php

use Flarum\Api\Context;
use Flarum\Api\Resource\UserResource;
use Flarum\Api\Schema\Str;
use Flarum\Extend;
use Flarum\User\Event\LoggedOut;
use Flarum\User\Event\Registered;
use Flarum\User\User;
use Maicol07\SSO\JWTSSOController;
use Maicol07\SSO\Listener\ActivateUser;
use Maicol07\SSO\Listener\AddLogoutRedirect;
use Maicol07\SSO\Listener\LoadSettingsFromDatabase;
use Maicol07\SSO\Listener\ProviderModeListener;
use Maicol07\SSO\Middleware\LoginMiddleware;
use Maicol07\SSO\Middleware\LogoutMiddleware;

$settings = [
    'signup_url',
    'login_url',
    'logout_url',
    'manage_account_url',
    'manage_account_btn_open_in_new_tab',
    'remove_login_btn',
    'remove_signup_btn',
    'provider_mode'
];

$settingsExtender = new Extend\Settings();
foreach ($settings as $name) {
    $settingsExtender->serializeToForum("maicol07-sso.$name", "maicol07-sso.$name");
}

return [
    // Frontend extenders (JS)
    (new Extend\Frontend('forum'))->js(__DIR__ . '/js/dist/forum.js'),
    (new Extend\Frontend('admin'))->js(__DIR__ . '/js/dist/admin.js'),

    // Locales
    new Extend\Locales(__DIR__ . '/locale'),

    // Events
    (new Extend\Event())
        ->listen(Registered::class, ActivateUser::class)
        ->listen(LoggedOut::class, AddLogoutRedirect::class)
        ->subscribe(ProviderModeListener::class)
        ->subscribe(LoadSettingsFromDatabase::class),

    // API
    (new Extend\ApiResource(UserResource::class))
        ->field('avatarUrl', static fn (Str $field): Str => $field
            ->nullable()
            ->rule('url:http,https')
            ->maxLength(255)
            ->writable(static fn (User $user, Context $context): bool => $context->getActor()->isAdmin())
            ->set(static function (User $user, ?string $value): void {
                if ($value !== null && $value !== $user->avatar_url) {
                    $user->changeAvatarPath($value);
                }
            })),

    // Middleware
    (new Extend\Middleware('forum'))
        ->add(LoginMiddleware::class)
        ->add(LogoutMiddleware::class),

    // Routes
    (new Extend\Routes('api'))->get('/sso/jwt', 'maicol07.jwt-auth', JWTSSOController::class),

    // Settings
    $settingsExtender
];
