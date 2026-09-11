<?php

declare(strict_types=1);

use App\DTO\CreerReservationDTO;
use App\Repository\EloquentSalleRepository;
use App\Repository\EloquentReservationRepository;
use App\Service\CreerReservationService;
use Dotenv\Dotenv;

require __DIR__ . '/../vendor/autoload.php';

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$initDb = require __DIR__ . '/../config/database.php';
$initDb();

$service = new CreerReservationService(
    new EloquentSalleRepository(),
    new EloquentReservationRepository()
);

$dto = CreerReservationDTO::fromArray([
    'salle_id' => 1,
    'responsable' => 'Khoudoss Mbacke',
    'email' => 'khoudossmbacke@gmail.com',
    'motif' => "damay tester",
    'date_debut' => (new DateTime('+1 day 10:00'))->format('Y-m-d H:i:s'),
    'date_fin' => (new DateTime('+1 day 12:00'))->format('Y-m-d H:i:s'),
]);

try {
    $reservation = $service->executer($dto);
    echo " Réservation créée avec l'ID :". $reservation->id . PHP_EOL;
    }
 catch (\Throwable $e) {
    echo "Erreur : " . $e->getMessage() . PHP_EOL;
}