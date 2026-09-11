<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

final class ReservationIntrouvableException extends RuntimeException{
    public static function pourId(int $id): self{
        return new self("La réservation #{$id} est introuvable.");
    }
}