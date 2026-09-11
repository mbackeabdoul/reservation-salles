<?php


namespace App\Exception;

use RuntimeException;

final class SalleIntrouvableException extends RuntimeException{
    public static function pourId(int $id): self{
        return new self("La salle #{$id} est introuvable.");
    }
}