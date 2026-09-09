<?php

declare(strict_types=1);

namespace App\Validation;

use App\Validation\Rules\RespectRuleAdapter;
use Respect\Validation\Validator as v;

class ReservationValidator implements ValidatorInterface
{
    public function validate(array $data): ValidationResult
    {
        $rules = [
            'salle_id' => new RespectRuleAdapter(
                v::intVal()->positive(),
                "L'identifiant de la salle est invalide."
            ),
            'responsable' => new RespectRuleAdapter(
                v::stringType()->length(2, 120),
                "Le responsable doit contenir entre 2 et 120 caractères."
            ),
            'email' => new RespectRuleAdapter(
                v::email(),
                "L'adresse électronique est invalide."
            ),
            'motif' => new RespectRuleAdapter(
                v::stringType()->length(5, 255),
                "Le motif doit contenir entre 5 et 255 caractères."
            ),
            'date_debut' => new RespectRuleAdapter(
                v::date(),
                "La date de début est invalide."
            ),
            'date_fin' => new RespectRuleAdapter(
                v::date(),
                "La date de fin est invalide."
            ),
        ];

        $erreurs = [];

        foreach ($rules as $field => $rule) {
            if (!$rule->isValid($data[$field] ?? null)) {
                $erreurs[$field] = $rule->errorMessage();
            }
        }

        $valide = count($erreurs) === 0;

        return new ValidationResult($valide, $erreurs, $data);
    }
}