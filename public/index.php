<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

$dispatcher=FastRoute\simpleDispatcher(require __DIR__ .'/../routes/web.php');

require __DIR__ . '/../config/database.php';
use App\Controller\SalleController;
use App\Repository\EloquentSalleRepository;
use App\Validation\SalleValidator;
use App\View\View;
$view = new View(__DIR__ . '/../templates');
$salleRepo = new EloquentSalleRepository();
$validator = new SalleValidator();
$controller = new SalleController($salleRepo, $validator, $view);
$controller->index();