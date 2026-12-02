<?php

declare(strict_types=1);

namespace App\Ai;

use App\Entity\RelanceBrouillon;
use App\Repository\EmpruntRepository;
use App\Repository\RelanceBrouillonRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Agent de suivi des emprunts et de relance.
 *
 * Responsabilités :
 *  - lire les emprunts en retard (outil en lecture seule) ;
 *  - demander au client LLM un e-mail personnalisé ;
 *  - enregistrer un brouillon EN_ATTENTE de validation humaine.
 *
 * L'agent ne possède aucun outil d'écriture dans la base ni d'envoi d'e-mail.
 */
final class RelanceAgent
{
    public function __construct(
        private readonly EmpruntRepository $empruntRepository,
        private readonly RelanceBrouillonRepository $brouillonRepository,
        private readonly LlmClientInterface $llmClient,
        private readonly EntityManagerInterface $em,
    ) {
    }

    /**
     * Analyse les retards et crée les brouillons manquants.
     *
     * @return int Nombre de brouillons créés
     */
    public function analyserLesRetards(): int
    {
        $cree = 0;

        foreach ($this->empruntRepository->findEnRetard() as $emprunt) {
            if ($this->brouillonRepository->aDejaEteRelanceRecemment($emprunt->getId())) {
                continue;
            }

            $contenu = $this->llmClient->genererRelance($emprunt);

            $brouillon = (new RelanceBrouillon())
                ->setEmprunt($emprunt)
                ->setObjet($contenu['objet'])
                ->setCorps($contenu['corps']);

            $this->em->persist($brouillon);
            $cree++;
        }

        if ($cree > 0) {
            $this->em->flush();
        }

        return $cree;
    }
}
