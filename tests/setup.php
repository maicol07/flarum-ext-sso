<?php

// Installs the test forum (SQLite by default, see the DB_* variables of flarum/testing).

use Flarum\Testing\integration\Setup\SetupScript;

require __DIR__ . '/../vendor/autoload.php';

(new SetupScript())->run();
