<?php

declare(strict_types=1);

namespace App\Validation;

class ValidationResult
{
    private bool $valide;
    private array $erreurs;
    private array $donneesAcceptees;

    public function __construct(bool $valide, array $erreurs, array $donneesAcceptees)
    {
        $this->valide = $valide;
        $this->erreurs = $erreurs;
        $this->donneesAcceptees = $donneesAcceptees;
    }

    public function isValid(): bool
    {
        return $this->valide;
    }

    public function errors(): array
    {
        return $this->erreurs;
    }

    public function getDonneesAcceptees(): array
    {
        return $this->donneesAcceptees;
    }
}