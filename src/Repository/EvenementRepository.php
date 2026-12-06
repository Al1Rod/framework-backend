<?php

namespace App\Repository;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Evenement>
 */
class EvenementRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Evenement::class);
    }

    // Evenements a venir + filtre categorie, tri date croissante
    public function findAVenir(?Categorie $categorie): array
    {
        $query = $this->createQueryBuilder('e')
            ->andWhere('e.dateEvenement > :maintenant')
            ->setParameter('maintenant', new \DateTimeImmutable())
            ->orderBy('e.dateEvenement', 'ASC');

        // Filtre categorie
        if ($categorie) {
            $query->andWhere('e.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        return $query->getQuery()->getResult();
    }

    // Evenements complets : somme des places reservees (reservations actives) >= places totales
    public function findComplets(): array
    {
        return $this->createQueryBuilder('e')
            ->join('e.reservations', 'r', 'WITH', 'r.etat = true')
            ->groupBy('e.id')
            ->having('SUM(r.nbPlaces) >= e.nbPlaces')
            ->orderBy('e.dateEvenement', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
