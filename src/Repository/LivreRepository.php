<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Livre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Livre>
 */
class LivreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Livre::class);
    }

    /**
     * Recherche par catégorie, auteur et/ou éditeur.
     * @return Livre[]
     */
    public function findBySearch(?string $categorie, ?string $auteur, ?string $editeur): array
    {
        $qb = $this->createQueryBuilder('l')
            ->leftJoin('l.categorie', 'c')
            ->leftJoin('l.editeur', 'e')
            ->leftJoin('l.auteurs', 'a');

        if ($categorie) {
            $qb->andWhere('c.nom = :cat')->setParameter('cat', $categorie);
        }
        if ($auteur) {
            $qb->andWhere('a.nom LIKE :aut OR a.prenom LIKE :aut')
               ->setParameter('aut', '%' . $auteur . '%');
        }
        if ($editeur) {
            $qb->andWhere('e.nom = :ed')->setParameter('ed', $editeur);
        }

        return $qb->orderBy('l.titre', 'ASC')->getQuery()->getResult();
    }
}
