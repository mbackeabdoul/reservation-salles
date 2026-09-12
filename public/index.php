<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;
use DI\ContainerBuilder;

if (file_exists(dirname(__DIR__) . '/.env')) {
    Dotenv::createImmutable(dirname(__DIR__))->load();
}

$builder = new ContainerBuilder();
$builder->addDefinitions(dirname(__DIR__) . '/config/container.php');
$container = $builder->build();

$container->get(\Illuminate\Database\Capsule\Manager::class);

$dispatcher = FastRoute\simpleDispatcher(require dirname(__DIR__) . '/routes/web.php');

$router = require dirname(__DIR__) . '/routes/index.php';
$router($dispatcher, $container);