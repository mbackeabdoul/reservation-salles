<?php

declare(strict_types=1);

namespace App\Validation\Rules;

use DateTime;

final class DateTimeFormatRule implements RuleInterface
{
    public function __construct(
        private readonly string $format = 'Y-m-d\TH:i'
    ) {
    }

    public function isValid(mixed $value): bool
    {
        if (!is_string($value)) {
            return false;
        }

        $date = DateTime::createFromFormat($this->format, $value);

        return $date !== false && $date->format($this->format) === $value;
    }

    public function errorMessage(): string
    {
        return "Le format de date attendu est invalide.";
    }
}