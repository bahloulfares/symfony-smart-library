<?php

declare(strict_types=1);

namespace App\Ai\Tool;

use App\Entity\Emprunt;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

/**
 * Outil IA en lecture seule : liste les emprunts en retard.
 *
 * Aucune écriture en base n'est possible depuis cet outil.
 */
#[AsTool(name: 'EmpruntsEnRetardTool', description: 'Liste les emprunts en retard (lecture seule).')]
final class EmpruntsEnRetardTool
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return list<array{emprunt_id:int, email:string, livre:string, retour_prevu:string, jours_retard:int}> */
    public function __invoke(): array
    {
        $maintenant = new \DateTimeImmutable();

        /** @var Emprunt[] $emprunts */
        $emprunts = $this->em->createQueryBuilder()
            ->select('e', 'u', 'l')
            ->from(Emprunt::class, 'e')
            ->join('e.etudiant', 'u')
            ->join('e.livre', 'l')
            ->where('e.dateRetour IS NULL')
            ->andWhere('e.dateRetourPrevue < :maintenant')
            ->andWhere('e.statut = :enCours')
            ->setParameter('maintenant', $maintenant)
            ->setParameter('enCours', 'EN_COURS')
            ->orderBy('e.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();

        $resultats = [];
        foreach ($emprunts as $emprunt) {
            $resultats[] = [
                'emprunt_id' => $emprunt->getId(),
                'email' => $emprunt->getEtudiant()?->getEmail() ?? '',
                'livre' => $emprunt->getLivre()?->getTitre() ?? '',
                'retour_prevu' => $emprunt->getDateRetourPrevue()?->format('Y-m-d') ?? '',
                'jours_retard' => $emprunt->getJoursRetard(),
            ];
        }

        return $resultats;
    }
}
