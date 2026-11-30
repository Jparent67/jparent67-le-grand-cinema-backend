<?php

namespace App\Service;

use App\Entity\Seance;
use App\Repository\ReservationRepository;

class DisponibiliteService
{
    public function __construct(
        private ReservationRepository $reservationRepository
    ) {
    }

    /**
     * Retourne le nombre de places disponibles pour une séance.
     */
    public function getPlacesDisponibles(Seance $seance): int
    {
        $capacite = $seance->getSalle()->getCapacity();

        if ($capacite === null) {
            throw new \LogicException(
                'La capacité de la salle n’est pas définie.'
            );
        }

        $placesOccupees = $this->reservationRepository
            ->getReservedQuantityForSeance(
                $seance->getId(),
                new \DateTimeImmutable()
            );

        return max(0, $capacite - $placesOccupees);
    }
}
