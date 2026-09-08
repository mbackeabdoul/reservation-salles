<?php

declare(strict_types=1);

namespace App\Database;

final class MigrationRunner
{
    public function __construct(
        private readonly string $migrationsPath
    ) {
    }

    public function run(): void
    {
        $files = glob($this->migrationsPath . '/*.php');
        sort($files);

        foreach ($files as $file) {
            echo "Exécution de : " . basename($file) . PHP_EOL;
            $migration = require $file;
            $migration();
        }

        echo "Migrations terminées." . PHP_EOL;
    }
}