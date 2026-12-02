<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\RelanceBrouillon;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

/**
 * Envoi des relances validées.
 *
 * Deux comportements, TOUJOURS les deux :
 *  1. écrit un fichier .eml dans var/mail (hors-ligne, traçable) ;
 *  2. si un Symfony Mailer est disponible, ENVOIE RÉELLEMENT l'e-mail via le
 *     transport configuré par MAILER_DSN (null://null => aucun envoi ; smtp(s)://...
 *     => vraie livraison, ex. Gmail). Voir $mailer (optionnel).
 *
 * La validation humaine reste obligatoire en amont (contrôleur /admin/relances).
 */
final class RelanceMailer
{
    public function __construct(
        private readonly string $projectDir,
        private readonly ?MailerInterface $mailer = null,
        private readonly string $fromAddress = 'bibliotheque@iset-sfax.tn',
        private readonly string $fromName = 'Bibliotheque ISET Sfax',
    ) {
    }

    /**
     * @return string Chemin du fichier .eml généré
     */
    public function envoyer(RelanceBrouillon $brouillon): string
    {
        $destinataire = $brouillon->getEmprunt()?->getEtudiant()?->getEmail() ?? 'inconnu@biblio.tn';
        $objet = $brouillon->getObjet() ?? '';
        $corps = $brouillon->getCorps() ?? '';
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

        // 1) Copie hors-ligne .eml (toujours écrite).
        $contenu = sprintf(
            "From: %s <%s>\r\n" .
            "To: %s\r\n" .
            "Subject: %s\r\n" .
            "Content-Type: text/plain; charset=UTF-8\r\n" .
            "X-Statut-Relance: %s\r\n" .
            "\r\n%s\r\n",
            $this->fromName,
            $this->fromAddress,
            $destinataire,
            $this->encodeHeader($objet),
            $brouillon->getStatut() ?? '',
            $corps,
        );

        if (file_put_contents($path, $contenu) === false) {
            throw new \RuntimeException('Impossible d\'écrire le message dans var/mail.');
        }

        // 2) Envoi réel via symfony/mailer si un transport est configuré.
        //    (null://null => no-op ; smtp(s)://... => livraison, ex. Gmail).
        //    Une erreur SMTP remonte (le .eml reste écrit ; statut non basculé ENVOYEE).
        if ($this->mailer !== null) {
            $email = (new Email())
                ->from(new Address($this->fromAddress, $this->fromName))
                ->to($destinataire)
                ->subject($objet)
                ->text($corps, 'utf-8');

            $this->mailer->send($email);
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
