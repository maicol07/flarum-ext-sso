<?php

namespace Maicol07\SSO\Listener;

use Flarum\User\AvatarUploader;
use Flarum\User\Event\Saving;
use Illuminate\Support\Arr;
use Intervention\Image\ImageManager;

readonly class UserUpdated
{
    public function __construct(
        private ImageManager $imageManager,
        private AvatarUploader $avatarUploader
    ) {}

    final public function __invoke(Saving $event): void
    {
        $user = $event->user;
        $avatar_url = Arr::get($event->data, 'attributes.avatarUrl');

        if (!empty($avatar_url)) {
            $image = $this->imageManager->read($avatar_url);
            $this->avatarUploader->upload($user, $image);
        }
    }
}
