<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Emprunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Emprunt>
 */
class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    /** @return Emprunt[] */
    public function findEnRetard(): array
    {
        return $this->createQueryBuilder('e')
            ->join('e.etudiant', 'u')
            ->join('e.livre', 'l')
            ->where('e.dateRetour IS NULL')
            ->andWhere('e.dateRetourPrevue < :now')
            ->andWhere('e.statut = :enCours')
            ->setParameter('now', new \DateTimeImmutable())
            ->setParameter('enCours', 'EN_COURS')
            ->addSelect('u', 'l')
            ->getQuery()
            ->getResult();
    }

    /** @return Emprunt[] Emprunts actifs (non rendus) d'un étudiant */
    public function findActifsByEtudiant(int $etudiantId): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.etudiant = :id')
            ->andWhere('e.dateRetour IS NULL')
            ->setParameter('id', $etudiantId)
            ->getQuery()
            ->getResult();
    }

    public function countActifsByEtudiant(int $etudiantId): int
    {
        return (int) $this->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->where('e.etudiant = :id')
            ->andWhere('e.dateRetour IS NULL')
            ->setParameter('id', $etudiantId)
            ->getQuery()
            ->getSingleScalarResult();
    }
}
