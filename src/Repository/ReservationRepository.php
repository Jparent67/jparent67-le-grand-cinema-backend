<?php

namespace App\Repository;

use App\Entity\Reservation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Reservation>
 */
class ReservationRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reservation::class);
    }

    /**
     * Calcule le nombre de places réservées ou temporairement bloquées
     * pour une séance donnée.
     */
    public function getReservedQuantityForSeance(
        int $seanceId,
        \DateTimeImmutable $now
    ): int {
        $quantity = $this->createQueryBuilder('r')
            ->select('COALESCE(SUM(r.quantity), 0)')
            ->where('IDENTITY(r.seance) = :seanceId')
            ->andWhere(
                'r.status = :confirmed
                OR (r.status = :pending AND r.expiresAt > :now)'
            )
            ->setParameter('seanceId', $seanceId)
            ->setParameter('confirmed', 'confirmed')
            ->setParameter('pending', 'pending')
            ->setParameter('now', $now)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $quantity;
    }

    /**
     * Marque comme expirées les réservations temporaires arrivées à échéance.
     *
     * @return int Nombre de réservations expirées
     */
    public function expireReservations(\DateTimeImmutable $now): int
    {
        return $this->createQueryBuilder('r')
            ->update()
            ->set('r.status', ':expired')
            ->where('r.status = :pending')
            ->andWhere('r.expiresAt IS NOT NULL')
            ->andWhere('r.expiresAt <= :now')
            ->setParameter('expired', 'expired')
            ->setParameter('pending', 'pending')
            ->setParameter('now', $now)
            ->getQuery()
            ->execute();
    }
}
