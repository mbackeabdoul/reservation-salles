<?php

declare(strict_types=1);

use function DI\autowire;
use function DI\factory;
use function DI\get;

use Illuminate\Database\Capsule\Manager as Capsule;
use App\Repository\SalleRepositoryInterface;
use App\Repository\EloquentSalleRepository;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\EloquentReservationRepository;
use App\View\View;

return [
    Capsule::class => factory(function (): Capsule {
        $initDb = require dirname(__DIR__) . '/config/database.php';
        return $initDb();
    }),
    SalleRepositoryInterface::class => autowire(EloquentSalleRepository::class),
    ReservationRepositoryInterface::class => autowire(EloquentReservationRepository::class),

    'templatesPath' => dirname(__DIR__) . '/templates',

    View::class => autowire()->constructorParameter('templatesPath', get('templatesPath')),

];