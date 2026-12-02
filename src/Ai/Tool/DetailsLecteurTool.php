<?php

declare(strict_types=1);

namespace App\Ai\Tool;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

/** Outil IA en lecture seule : informations de contact d'un lecteur. */
#[AsTool(name: 'DetailsLecteurTool', description: 'Informations de contact du lecteur (lecture seule).')]
final class DetailsLecteurTool
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** @return array<string, mixed> */
    public function __invoke(int $id): array
    {
        $user = $this->em->find(User::class, $id);

        if (!$user) {
            return ['error' => 'Lecteur introuvable'];
        }

        return [
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'nom' => $user->getNom(),
            'roles' => $user->getRoles(),
        ];
    }
}
