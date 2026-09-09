<?php

declare(strict_types=1);

namespace App\Validation;

use App\Validation\Rules\RespectRuleAdapter;
use Respect\Validation\Validator as v;

class SalleValidator implements ValidatorInterface
{
    private const TYPES_AUTORISES = ['cours', 'informatique', 'laboratoire', 'amphitheatre', 'reunion'];

    public function validate(array $data): ValidationResult
    {
        $rules = [
            'nom' => new RespectRuleAdapter(
                v::stringType()->length(2, 100),
                "Le nom doit contenir entre 2 et 100 caractères."
            ),
            'batiment' => new RespectRuleAdapter(
                v::stringType()->length(2, 100),
                "Le bâtiment doit contenir entre 2 et 100 caractères."
            ),
            'capacite' => new RespectRuleAdapter(
                v::intVal()->between(1, 1000),
                "La capacité doit être un nombre entre 1 et 1000."
            ),
            'type' => new RespectRuleAdapter(
                v::in(self::TYPES_AUTORISES),
                "Le type de salle n'est pas autorisé."
            ),
            'active' => new RespectRuleAdapter(
                v::boolType(),
                "Le champ actif doit être un booléen."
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