<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;

if (file_exists(dirname(__DIR__) . '/.env')) {
    Dotenv::createImmutable(dirname(__DIR__))->load();
}

$initDb = require dirname(__DIR__) . '/config/database.php';
$initDb();

$dispatcher = FastRoute\simpleDispatcher(require dirname(__DIR__) . '/routes/web.php');

$router = require dirname(__DIR__) . '/routes/index.php';
$router($dispatcher, dirname(__DIR__) . '/templates');