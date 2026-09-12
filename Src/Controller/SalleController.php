<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\CreerSalleDTO;
use App\Model\Salle;
use App\Repository\SalleRepositoryInterface;
use App\Validation\SalleValidator;
use App\View\View;

final class SalleController extends AbstractController{
    public function __construct(
        private readonly SalleRepositoryInterface $salles,
        private readonly SalleValidator $validator,
        View $view
    ) {
        parent::__construct($view);
    }

    public function index(): void {
        $this->view->render('salle/index', [
            'salles' => $this->salles->findAll(),
        ]);
    }

    public function show(array $params): void{
        $salle = $this->salles->findById((int) $params['id']);

        if ($salle === null) {
            $this->afficher404();
            return;
        }

        $this->view->render('salle/show', ['salle' => $salle]);
    }

    public function create():void
    {
        $this->view->render('salle/form', ['errors' => [], 'old' => []]);
    }

    public function store():void{
        $data = $_POST;
        $data['active'] = isset($data['active']);

        $resultat = $this->validator->validate($data);

        if (!$resultat->isValid()) {
            $this->afficherErreurValidation('salle/form', $resultat->errors(), $data);
            return;
        }

        $dto = CreerSalleDTO::fromArray($resultat->getDonneesAcceptees());
        $salle = new Salle([
            'nom'=> $dto->nom,
            'batiment'=> $dto->batiment,
            'capacite'=> $dto->capacite,
            'type'=> $dto->type,
            'active'=> $dto->active,
        ]);
        $salle = $this->salles->save($salle);
        $this->rediriger('/salles/' . $salle->id);
    }

    public function edit(array $params): void {
        $salle = $this->salles->findById((int) $params['id']);

        if ($salle === null) {
            $this->afficher404();
            return;
        }
        $this->view->render('salle/form',['salle' => $salle, 'errors' => [], 'old' => []]);
    }

    public function update(array $params):void{
        $salle = $this->salles->findById((int) $params['id']);

        if ($salle === null) {
            $this->afficher404();
            return;
        }
        $data = $_POST;
        $data['active'] = isset($data['active']);
        $resultat = $this->validator->validate($data);
        if (!$resultat->isValid()) {
            $this->afficherErreurValidation('salle/form', $resultat->errors(), $data, ['salle' => $salle]);
            return;
        }
        $donnees = $resultat->getDonneesAcceptees();
        $salle->nom = $donnees['nom'];
        $salle->batiment = $donnees['batiment'];
        $salle->capacite = $donnees['capacite'];
        $salle->type = $donnees['type'];
        $salle->active = $donnees['active'];
        $this->salles->save($salle);
        $this->rediriger('/salles/'. $salle->id);
    }
}