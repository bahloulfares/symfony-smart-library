<?php

declare(strict_types=1);

namespace App\Ai;

use App\Entity\Emprunt;

/**
 * Contrat minimal pour le « cerveau » de l'agent de relance.
 *
 * Une implémentation locale (gabarit) est utilisée par défaut ; une
 * implémentation Ollama peut être branchée sans modifier le reste du code.
 */
interface LlmClientInterface
{
    /**
     * @return array{objet: string, corps: string}
     */
    public function genererRelance(Emprunt $emprunt): array;
}
