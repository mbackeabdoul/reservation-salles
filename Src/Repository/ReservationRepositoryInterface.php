<?php


namespace App\Repository;

use App\Model\Reservation;
use DateTimeImmutable;

interface ReservationRepositoryInterface
{
    public function findAll(): array;

    public function findBySalle(int $salleId): array;

    public function findById(int $id): ?Reservation;

    public function findConflit(
        int $salleId,
        DateTimeImmutable $dateDebut,
        DateTimeImmutable $dateFin
    ): ?Reservation;

    public function save(Reservation $reservation): Reservation;

    public function annuler(Reservation $reservation): Reservation;
}