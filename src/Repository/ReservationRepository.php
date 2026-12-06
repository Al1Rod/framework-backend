<?php

namespace App\Repository;

use App\Entity\Evenement;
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

    // Reservations d'un evenement avec l'utilisateur charge dans la meme requete, plus recentes d'abord
    public function findByEvenementAvecUtilisateur(Evenement $evenement): array
    {
        return $this->createQueryBuilder('r')
            ->addSelect('u')
            ->join('r.utilisateur', 'u')
            ->andWhere('r.evenement = :evenement')
            ->setParameter('evenement', $evenement)
            ->orderBy('r.dateReservation', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
