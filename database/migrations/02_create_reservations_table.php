<?php

declare(strict_types=1);

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

return [
    'up' => function (): void {
        if (Capsule::schema()->hasTable('reservations')) {
            return;
        }

        Capsule::schema()->create('reservations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('salle_id')->constrained('salles');
        $table->string('responsable');
        $table->string('email');
        $table->string('motif');
        $table->dateTime('date_debut');
        $table->dateTime('date_fin');
        $table->enum('statut', ['confirmée', 'annulée'])->default('confirmée');
        $table->timestamps();
        });
    },

    'down' => function (): void {
        Capsule::schema()->dropIfExists('reservations');
    },
];