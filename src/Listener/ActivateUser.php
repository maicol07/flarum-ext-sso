<?php

namespace Maicol07\SSO\Listener;

use Flarum\User\Event\Registered;

class ActivateUser
{
    final public function __invoke(Registered $event): void
    {
        // The SSO plugins sign their users up with an admin API key: the others must confirm their email.
        if (!$event->actor?->isAdmin()) {
            return;
        }

        $user = $event->user;
        $user->activate();
        $user->save();
    }
}
