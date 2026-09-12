<?php

declare(strict_types=1);

namespace App\Controller;

use App\View\View;

abstract class AbstractController
{
    public function __construct(
        protected readonly View $view
    ) {
    }

    protected function rediriger(string $url): void{
        header('Location: ' . $url);
        exit;
    }

    protected function afficherErreurValidation(string $template, array $errors, array $data, array $extra = []): void{
        $this->view->render($template, array_merge($extra, [
            'errors' => $errors,
            'old' => $data,
        ]));
    }

    protected function afficher404(): void{
        header('HTTP/1.1 404 Not Found');
        $this->view->render('error/404');
    }

    protected function afficher405(array $methodesAutorisees): void {
        header('HTTP/1.1 405 Method Not Allowed');
        header('Allow: ' . implode(', ', $methodesAutorisees));
        $this->view->render('error/405');
    }
}