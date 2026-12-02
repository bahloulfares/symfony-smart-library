<?php

declare(strict_types=1);

namespace App\Ai\Tool;

use App\Entity\Livre;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

/** Outil IA en lecture seule : informations d'un livre du catalogue. */
#[AsTool(name: 'DetailsLivreTool', description: 'Informations du livre du catalogue (lecture seule).')]
final class DetailsLivreTool
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return array<string, mixed> */
    public function __invoke(int $id): array
    {
        $livre = $this->em->find(Livre::class, $id);

        if (!$livre) {
            return ['error' => 'Livre introuvable'];
        }

        $auteurs = [];
        foreach ($livre->getAuteurs() as $auteur) {
            $auteurs[] = $auteur->getNomComplet();
        }

        return [
            'id' => $livre->getId(),
            'titre' => $livre->getTitre(),
            'isbn' => $livre->getIsbn(),
            'annee' => $livre->getAnneePublication(),
            'quantite' => $livre->getQuantite(),
            'categorie' => $livre->getCategorie()?->getNom(),
            'editeur' => $livre->getEditeur()?->getNom(),
            'auteurs' => $auteurs,
        ];
    }
}
