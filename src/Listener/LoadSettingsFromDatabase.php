<?php

namespace Maicol07\SSO\Listener;

use Flarum\Settings\SettingsRepositoryInterface;
use Illuminate\Contracts\Events\Dispatcher;

readonly class LoadSettingsFromDatabase
{
    public function __construct(private SettingsRepositoryInterface $settings)
    {
    }

    final public function subscribe(Dispatcher $events): void
    {
        if ($this->settings->get('maicol07-sso.disable_login_btn')) {
            $this->settings->set('maicol07-sso.remove_login_btn', $this->settings->get('maicol07-sso.disable_login_btn'));
            $this->settings->set('maicol07-sso.remove_signup_btn', $this->settings->get('maicol07-sso.disable_signup_btn', '0'));
            $this->settings->delete('maicol07-sso.disable_login_btn');
            $this->settings->delete('maicol07-sso.disable_signup_btn');
        }

        if (!$this->settings->get('maicol07-sso.cookies_prefix')) {
            $this->settings->set('maicol07-sso.cookies_prefix', 'flarum');
        }
    }
}
