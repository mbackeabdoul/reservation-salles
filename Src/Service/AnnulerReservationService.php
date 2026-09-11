<?php

declare(strict_types=1);

namespace App\Service;

use App\Exception\ReservationIntrouvableException;
use App\Model\Reservation;
use App\Repository\ReservationRepositoryInterface;

final class AnnulerReservationService{
    public function __construct(
        private readonly ReservationRepositoryInterface $reservations
    ){
 }
    public function executer(int $reservationId): Reservation {
        $reservation = $this->reservations->findById($reservationId);

        if ($reservation === null) {
            throw ReservationIntrouvableException::pourId($reservationId);
        }

        $reservation->statut = 'annulée';

        return $this->reservations->save($reservation); 
    }
}