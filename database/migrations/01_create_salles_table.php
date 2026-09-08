<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

return [
    'up' => function (): void {
        if (Capsule::schema()->hasTable('salles')) {
            return;
        }
        Capsule::schema()->create('salles', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->string('batiment');
        $table->integer('capacite');
        $table->enum('type',['cours','informatique','laboratoire','amphitheatre','reunion']);
        $table->boolean('active')->default(true);
        $table->timestamps();
        });
    },
    'down' => function (): void {
        Capsule::schema()->dropIfExists('salles');
    },
];