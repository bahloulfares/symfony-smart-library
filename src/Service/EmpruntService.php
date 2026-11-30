<?php

namespace App\Service;

use App\Entity\Livre;
use App\Entity\User;
use App\Entity\Reservation;
use App\Entity\Emprunt;
use Doctrine\ORM\EntityManagerInterface;
use DateTimeImmutable;

class EmpruntService
{
    public function __construct(private EntityManagerInterface $em) {}

    /**
     * Enregistrer un emprunt.
     * Conditions :
     * 1. L'étudiant doit avoir une réservation ACTIVE pour ce livre
     * 2. L'étudiant ne doit pas avoir dépassé la limite de 3 emprunts simultanés
     * 3. La réservation devient HONOREE
     */
    public function emporter(Livre $livre, User $etudiant, Reservation $reservation): Emprunt
    {
        // 1. Vérifier que la réservation est ACTIVE et non expirée
        if ($reservation->getStatut() !== 'ACTIVE'
            || $reservation->getExpireLe() < new DateTimeImmutable()) {
            throw new \DomainException('Réservation absente ou expirée.');
        }

        // 2. Vérifier la limite d'emprunts (max 3 simultanés par étudiant)
        // 1b. La réservation doit appartenir à cet étudiant et à ce livre
        if ($reservation->getEtudiant()?->getId() !== $etudiant->getId()) {
            throw new \DomainException('La réservation n\'appartient pas à cet étudiant.');
        }
        if ($reservation->getLivre()?->getId() !== $livre->getId()) {
            throw new \DomainException('La réservation ne correspond pas à ce livre.');
        }

        // 2. Vérifier la limite d'emprunts (max 3 simultanés par étudiant)
        $nbEmpruntsActuels = $this->em->getRepository(Emprunt::class)->countActifsByEtudiant($etudiant->getId());

        if ($nbEmpruntsActuels >= 3) {
            throw new \DomainException('Vous avez atteint la limite maximale de 3 emprunts simultanés.');
        }

        // 3. La réservation passe en HONOREE
        $reservation->setStatut('HONOREE');

        $emprunt = new Emprunt();
        $emprunt->setLivre($livre);
        $emprunt->setEtudiant($etudiant);
        $emprunt->setReservation($reservation);
        $emprunt->setDateEmprunt(new DateTimeImmutable());
        $dureeEmprunt = new \DateInterval('P14D');
        $dateRetourPrevue = (new DateTimeImmutable())->add($dureeEmprunt);
        $emprunt->setDateRetourPrevue($dateRetourPrevue); // 14 jours
        $emprunt->setStatut('EN_COURS');

        $this->em->persist($emprunt);
        $this->em->flush();

        return $emprunt;
    }

    /**
     * Enregistrer le retour d'un livre.
     */
    public function retourner(Livre $livre, User $etudiant, Emprunt $emprunt): void
    {
        // Renseigner la date de retour
        // Déjà rendu : ne rien refaire
        if ($emprunt->getStatut() === 'RENDU' || $emprunt->getDateRetour() !== null) {
            return;
        }

        // Renseigner la date de retour
        $emprunt->setDateRetour(new DateTimeImmutable());

        // Mettre à jour le statut de l'emprunt
        $emprunt->setStatut('RENDU');

        $this->em->flush();
    }

    /**
     * Vérifier si un étudiant peut emprunter un livre (vérification préalable).
     */
    public function peutEmprunter(User $etudiant, Livre $livre, ?Reservation $reservation = null): array
    {
        // Vérifier la limite d'emprunts
        $nbEmprunts = $this->em->getRepository(Emprunt::class)->countActifsByEtudiant($etudiant->getId());
        $depasseLaLimite = $nbEmprunts >= 3;

        // Vérifier la réservation : active, non expirée, appartenant à cet étudiant et à ce livre
        $reservationInvalide = !$reservation
            || $reservation->getStatut() !== 'ACTIVE'
            || $reservation->getExpireLe() < new DateTimeImmutable()
            || $reservation->getEtudiant()?->getId() !== $etudiant->getId()
            || $reservation->getLivre()?->getId() !== $livre->getId();

        return [
            'emprunts_restants'   => max(0, 3 - $nbEmprunts),
            'depasse_la_limite'   => $depasseLaLimite,
            'reservation_invalide' => $reservationInvalide,
            'peut_emprunter'      => !$depasseLaLimite && !$reservationInvalide,
        ];
    }
}