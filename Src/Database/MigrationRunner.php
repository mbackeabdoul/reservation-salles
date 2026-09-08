<?php

declare(strict_types=1);

namespace App\Database;

final class MigrationRunner
{
    public function __construct(
        private readonly string $migrationsPath
    ) {
    }

    public function up(): void
    {
        $files = glob($this->migrationsPath . '/*.php');
        sort($files);

        foreach ($files as $file) {
            echo "Exécution (up) : " . basename($file) . PHP_EOL;
            $migration = require $file;
            $migration['up']();
        }

        echo "Migrations terminées." . PHP_EOL;
    }

    public function down(): void
    {
        $files = glob($this->migrationsPath . '/*.php');
        rsort($files); // ordre inversé pour annuler dans le bon sens

        foreach ($files as $file) {
            echo "Annulation (down) : " . basename($file) . PHP_EOL;
            $migration = require $file;
            $migration['down']();
        }

        echo "Rollback termineee." . PHP_EOL;
    }
}