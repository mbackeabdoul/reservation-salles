<?php

declare(strict_types=1);

use App\Model\Salle;

return function (): void {
    $salles = [
        ['nom' => 'Amphithéâtre A', 
        'batiment' => 'Bâtiment principal',
         'capacite' => 250, 
         'type' => 'amphitheatre'],
        ['nom' => 'Salle B12',
         'batiment' => 'Bâtiment B', 
         'capacite' => 40,
          'type' => 'cours'
          ],
        ['nom' => 'Laboratoire Chimie',
         'batiment' => 'Bâtiment C', 
         'capacite' => 24, 
         'type' => 'laboratoire'
         ],
        ['nom' => 'Salle Informatique 1', 
        'batiment' => 'Bâtiment D', 
        'capacite' => 30,
         'type' => 'informatique'
         ],
        ['nom' => 'Salle de réunion',
         'batiment' => 'Bâtiment principal',
          'capacite' => 12,
           'type' => 'reunion'
        ],
           ];

    foreach ($salles as $salle) {
        Salle::firstOrCreate(
            ['nom' => $salle['nom'], 'batiment' => $salle['batiment']],
            $salle
        );
    }

    echo "Données initiales insérées (ou déjà présentes)." ."\n";
};