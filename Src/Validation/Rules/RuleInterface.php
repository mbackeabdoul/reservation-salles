<?php

declare(strict_types=1);

namespace App\Validation\Rules;

interface RuleInterface{
    public function isValid(mixed $value): bool;
    public function errorMessage(): string;
}