<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;

return function (): Capsule {
    $capsule = new Capsule();

    $capsule->addConnection([
        'driver'=>'mysql',
        'host'=>$_ENV['DB_HOST'] ?? '127.0.0.1',
        'port'=>$_ENV['DB_PORT'] ?? '3306',
        'database'=>$_ENV['MYSQL_DATABASE'] ?? '',
        'username'=>$_ENV['MYSQL_USER'] ?? '',
        'password'=>$_ENV['MYSQL_PASSWORD'] ?? '',
        'charset'=>'utf8mb4',
        'collation'=>'utf8mb4_unicode_ci',
        'prefix'=> '',
    ]);

    $capsule->setAsGlobal();
    $capsule->bootEloquent();

    return $capsule;
};