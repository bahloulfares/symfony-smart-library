<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\RelanceBrouillon;

/**
 * Envoi « hors ligne » des relances validées.
 *
 * Chaque message est écrit dans var/mail sous forme de fichier .eml : aucun
 * serveur SMTP ni clé API n'est nécessaire pour la démonstration. Remplacer
 * cette classe par un service Symfony Mailer en production.
 */
final class RelanceMailer
{
    public function __construct(private readonly string $projectDir)
    {
    }

    /**
     * @return string Chemin du fichier .eml généré
     */
    public function envoyer(RelanceBrouillon $brouillon): string
    {
        $destinataire = $brouillon->getEmprunt()?->getEtudiant()?->getEmail() ?? 'inconnu@biblio.tn';
        $directory = $this->projectDir . '/var/mail';

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new \RuntimeException('Impossible de créer le répertoire var/mail.');
        }

        $filename = sprintf(
            '%s-%s.eml',
            (new \DateTimeImmutable())->format('Ymd-His'),
            preg_replace('/[^a-zA-Z0-9_-]/', '_', explode('@', $destinataire)[0]),
        );
        $path = $directory . '/' . $filename;

        $contenu = sprintf(
            "From: Bibliotheque ISET Sfax <bibliotheque@iset-sfax.tn>\r\n" .
            "To: %s\r\n" .
            "Subject: %s\r\n" .
            "Content-Type: text/plain; charset=UTF-8\r\n" .
            "X-Statut-Relance: %s\r\n" .
            "\r\n%s\r\n",
            $destinataire,
            $this->encodeHeader($brouillon->getObjet() ?? ''),
            $brouillon->getStatut() ?? '',
            $brouillon->getCorps() ?? '',
        );

        if (file_put_contents($path, $contenu) === false) {
            throw new \RuntimeException('Impossible d\'écrire le message dans var/mail.');
        }

        return $path;
    }

    private function encodeHeader(string $value): string
    {
        return str_contains($value, '?') || preg_match('/[^\x20-\x7E]/', $value)
            ? '=?UTF-8?B?' . base64_encode($value) . '?='
            : $value;
    }
}
