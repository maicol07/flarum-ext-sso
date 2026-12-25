<?php

use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Illuminate\Database\Eloquent\Model;

pest()->extend(TestCase::class)->use(RetrievesAuthorizedUsers::class)
    // Each test boots a new forum: register the model hooks again on its event dispatcher
    ->beforeEach(fn () => Model::clearBootedModels())
    ->in('Feature');
