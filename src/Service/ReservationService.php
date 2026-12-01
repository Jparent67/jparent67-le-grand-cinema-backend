<?php

namespace App\Service;

use App\Entity\Reservation;
use App\Entity\Seance;
use App\Repository\ReservationRepository;
use Doctrine\ORM\EntityManagerInterface;

class ReservationService
{
    private const HOLD_DURATION_MINUTES = 10;

    public function __construct(
        private EntityManagerInterface $entityManager,
        private ReservationRepository $reservationRepository,
        private DisponibiliteService $disponibiliteService
    ) {
    }

    /**
     * Crée une réservation temporaire pour une séance.
     */
    public function creerReservationTemporaire(
        Seance $seance,
        int $quantity
    ): Reservation {
        if ($quantity < 1) {
            throw new \InvalidArgumentException(
                'La quantité doit être supérieure à zéro.'
            );
        }

        return $this->entityManager->wrapInTransaction(function () use (
            $seance,
            $quantity
        ): Reservation {
            // Verrouiller la séance pour éviter les réservations simultanées.
            $this->entityManager->lock(
                $seance,
                \Doctrine\DBAL\LockMode::PESSIMISTIC_WRITE
            );

            $this->entityManager->refresh($seance);

            $now = new \DateTimeImmutable();

            // Libérer les réservations temporaires arrivées à expiration.
            $this->reservationRepository->expireReservations($now);

            // Recalculer les places disponibles après expiration.
            $available = $this->disponibiliteService
                ->getPlacesDisponibles($seance);

            if ($quantity > $available) {
                throw new \DomainException(
                    sprintf(
                        'Places insuffisantes. Il reste %d place(s) disponible(s).',
                        $available
                    )
                );
            }

            // Créer une réservation temporaire de 10 minutes.
            $reservation = new Reservation();
            $reservation->setQuantity($quantity);
            $reservation->setStatus('pending');
            $reservation->setCreatedAt($now);
            $reservation->setExpiresAt(
                $now->modify(
                    '+' . self::HOLD_DURATION_MINUTES . ' minutes'
                )
            );
            $reservation->setSeance($seance);

            $this->entityManager->persist($reservation);
            $this->entityManager->flush();

            return $reservation;
        });
    }
}
