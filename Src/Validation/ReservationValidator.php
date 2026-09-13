<?php

declare(strict_types=1);

namespace App\Validation;

use App\Validation\Rules\RespectRuleAdapter;
use Respect\Validation\Validator as v;
use DateTime;

class ReservationValidator implements ValidatorInterface{
public function validate(array $data): ValidationResult{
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
];

$erreurs = [];

foreach ($rules as $field => $rule) {
if (!$rule->isValid($data[$field] ?? null)) {
$erreurs[$field] = $rule->errorMessage();
}
}

if (DateTime::createFromFormat('Y-m-d\TH:i', $data['date_debut'] ?? '') === false) {
$erreurs['date_debut'] = "La date de début est invalide.";
}

if (DateTime::createFromFormat('Y-m-d\TH:i', $data['date_fin'] ?? '') === false) {
$erreurs['date_fin'] = "La date de fin est invalide.";
}

$valide = count($erreurs) === 0;

return new ValidationResult($valide, $erreurs, $data);
}
}