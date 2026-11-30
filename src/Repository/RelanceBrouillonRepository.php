<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\RelanceBrouillon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<RelanceBrouillon>
 */
class RelanceBrouillonRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, RelanceBrouillon::class);
    }

    /** Brouillons en attente de validation */
    public function findEnAttente(): array
    {
        return $this->createQueryBuilder('r')
            ->where('r.statut = :s')
            ->setParameter('s', 'EN_ATTENTE')
            ->orderBy('r.creeLe', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** Vérifie si un emprunt a déjà été relancé dans les 3 derniers jours */
    public function aDejaEteRelanceRecemment(int $empruntId): bool
    {
        $seuil = new \DateTimeImmutable('-3 days');
        $count = (int) $this->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.emprunt = :id')
            ->andWhere('r.creeLe > :seuil')
            ->andWhere('r.statut != :rejete')
            ->setParameter('id', $empruntId)
            ->setParameter('seuil', $seuil)
            ->setParameter('rejete', 'REJETEE')
            ->getQuery()
            ->getSingleScalarResult();

        return $count > 0;
    }
}
