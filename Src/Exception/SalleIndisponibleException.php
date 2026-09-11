<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

final class SalleIndisponibleException extends RuntimeException {
    public static function inactive(): self {
        return new self("Ce salle ne peut pas être reservee.");
    }

    public static function conflit():self{
        return new self("La salle est indisponible pendant cette période.");
    }

    public static function dureeExcessive():self{
        return new self("Une réservation ne peut pas dépasser quatre heures.");
    }

    public static function dateInvalide(): self{
        return new self("La date de début doit précéder la date de fin.");
    }

    public static function datePassee(): self {
        return new self("La reservation doit commencer dans le futur.");
    }
}