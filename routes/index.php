<?php

declare(strict_types=1);

use FastRoute\Dispatcher;

return function (Dispatcher $dispatcher, string $templatesPath): void {
    $httpMethod = $_SERVER['REQUEST_METHOD'];
    $uri = $_SERVER['REQUEST_URI'];

    if (false !== $position = strpos($uri, '?')) {
        $uri = substr($uri, 0, $position);
    }
    $uri = rawurldecode($uri);

    $routeInfo = $dispatcher->dispatch($httpMethod, $uri);

    switch ($routeInfo[0]) {
        case Dispatcher::NOT_FOUND:
            http_response_code(404);
            require $templatesPath . '/error/404.php';
            break;

        case Dispatcher::METHOD_NOT_ALLOWED:
            http_response_code(405);
            header('Allow: ' . implode(', ', $routeInfo[1]));
            require $templatesPath . '/error/405.php';
            break;

        case Dispatcher::FOUND:
            [$classe, $methode] = $routeInfo[1];
            $controleur = new $classe();
            $controleur->$methode($routeInfo[2]);
            break;
    }
};