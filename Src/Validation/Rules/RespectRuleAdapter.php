<?php

declare(strict_types=1);

namespace App\Validation\Rules;

use Respect\Validation\Validatable;

final class RespectRuleAdapter implements RuleInterface
{
    public function __construct(
        private readonly Validatable $rule,
        private readonly string $message
    ) {
    }

    public function isValid(mixed $value): bool
    {
        return $this->rule->validate($value);
    }

    public function errorMessage(): string
    {
        return $this->message;
    }
}