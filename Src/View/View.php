<?php

declare(strict_types=1);

namespace App\View;

final class View
{
    public function __construct(
        private readonly string $templatesPath
    ) {
    }

    public function render(string $template, array $data = []): void
    {
        header('Content-Type: text/html; charset=UTF-8');
        extract($data);

        ob_start();
        require $this->templatesPath . '/' . $template . '.php';
        $contenu = ob_get_clean();

        $titre = $data['titre'] ?? 'Réservation de salles';

        require $this->templatesPath . '/layout/base.php';
    }

    // public function renderJson(array $data, int $statusCode = 200): void
    // {
    //     http_response_code($statusCode);
    //     header('Content-Type: application/json; charset=UTF-8');
    //     echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    // }

    public static function e(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
