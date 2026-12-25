<?php

namespace Maicol07\SSO\Listener;

use Flarum\Foundation\Config;
use Flarum\Settings\SettingsRepositoryInterface;

readonly class AddLogoutRedirect
{
    public function __construct(private Config $config, private SettingsRepositoryInterface $settings)
    {
    }

    final public function __invoke(): void
    {
        if (isset($_GET['redirect']) && $_GET['redirect'] === 'false') {
            $url = $this->config['url'];
            header("Location: $url" . $_GET['path']);
            return;
        }

        if ($this->settings->get('maicol07-sso.provider_mode') !== '1') {
            $url = $this->settings->get('maicol07-sso.logout_url');

            header('Location: ' . $url);
            die();
        }
    }
}
