<?php

declare(strict_types=1);

namespace App\Controller;

use App\DTO\CreerReservationDTO;
use App\Exception\ReservationIntrouvableException;
use App\Exception\SalleIndisponibleException;
use App\Exception\SalleIntrouvableException;
use App\Repository\ReservationRepositoryInterface;
use App\Repository\SalleRepositoryInterface;
use App\Service\AnnulerReservationService;
use App\Service\CreerReservationService;
use App\Validation\ReservationValidator;
use App\View\View;

final class ReservationController extends AbstractController
{
    public function __construct(
        private readonly ReservationRepositoryInterface $reservations,
        private readonly SalleRepositoryInterface $salles,
        private readonly ReservationValidator $validator,
        private readonly CreerReservationService $creerService,
        private readonly AnnulerReservationService $annulerService,
        View $view
    ) {
        parent::__construct($view);
    }

    public function index(array $params = []): void
    {
        $salleId = $params['salle_id'] ?? null;

        $reservations = $salleId !== null
            ? $this->reservations->findBySalle((int) $salleId)
            : $this->reservations->findAll();

        $this->view->render('reservation/index', ['reservations' => $reservations]);
    }

    public function show(array $params): void{
        $reservation = $this->reservations->findById((int) $params['id']);

        if ($reservation === null) {
            $this->afficher404();
            return;
        }

        $this->view->render('reservation/show', ['reservation' => $reservation]);
    }

    public function create(): void{
        $this->view->render('reservation/form', [
            'salles' => $this->salles->findAll(),
            'errors' => [],
            'old' => [],
        ]);
    }

    public function store(): void{
        $data = $_POST;
        $resultat = $this->validator->validate($data);
        if (!$resultat->isValid()) {
            $this->afficherErreurValidation('reservation/form', $resultat->errors(), $data, [
                'salles' => $this->salles->findAll(),
            ]);
            return;
        }

        $dto = CreerReservationDTO::fromArray($resultat->getDonneesAcceptees());

        try {
            $reservation = $this->creerService->executer($dto);
        } catch (SalleIndisponibleException|SalleIntrouvableException $e) {
            $this->afficherErreurValidation('reservation/form', ['general' => $e->getMessage()], $data, [
                'salles' => $this->salles->findAll(),
            ]);
            return;
        }

        $this->rediriger('/reservations/' . $reservation->id);
    }

    public function cancel(array $params): void {
        try {
            $this->annulerService->executer((int) $params['id']);
        } catch (ReservationIntrouvableException) {
            $this->afficher404();
            return;
        }

        $this->rediriger('/reservations');
    }
}