<?php
//Solution de secours : utilise des modèles de texte prédéfinis si le service IA n'est pas disponible.
declare(strict_types=1);

namespace App\Ai;

use App\Entity\Emprunt;

/**
 * Mode dégradé, toujours disponible : rédige une relance à partir d'un gabarit.
 *
 * Les données de la base sont insérées comme du texte brut : aucun contenu
 * provenant d'un utilisateur n'est interprété comme une instruction.
 */
final class TemplateLlmClient implements LlmClientInterface
{
    public function genererRelance(Emprunt $emprunt): array
    {
        $etudiant = $emprunt->getEtudiant();
        $livre = $emprunt->getLivre();
        $jours = $emprunt->getJoursRetard();

        $objet = sprintf(
            'Rappel : retour du livre « %s » (%d jour(s) de retard)',
            $livre?->getTitre() ?? 'ouvrage emprunté',
            $jours,
        );

        $corps = sprintf(
            "Bonjour %s,\n\n" .
            "Notre bibliothèque vous rappelle que l'ouvrage « %s » emprunté le %s devait être retourné avant le %s.\n" .
            "Le retour accuse actuellement un retard de %d jour(s).\n\n" .
            "Nous vous saurions gré de bien vouloir le rapporter dès que possible à l'accueil de la bibliothèque.\n" .
            "Si vous avez déjà effectué le retour, merci de nous en informer.\n\n" .
            "Cordialement,\n" .
            "L'équipe de la bibliothèque — ISET Sfax",
            $etudiant?->getNom() ?: 'étudiant',
            $livre?->getTitre() ?? 'ouvrage emprunté',
            $emprunt->getDateEmprunt()?->format('d/m/Y') ?? '—',
            $emprunt->getDateRetourPrevue()?->format('d/m/Y') ?? '—',
            $jours,
        );

        return ['objet' => $objet, 'corps' => $corps];
    }
}
