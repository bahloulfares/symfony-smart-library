<?php

namespace App\Service;

use App\Entity\Livre;
use App\Entity\Utilisateur;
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
    public function emporter(Livre $livre, Utilisateur $etudiant, Reservation $reservation): Emprunt
    {
        // 1. Vérifier que la réservation est ACTIVE et non expirée
        if ($reservation->getStatut() !== 'ACTIVE'
            || $reservation->getExpireLe() < new DateTimeImmutable()) {
            throw new \DomainException('Réservation absente ou expirée.');
        }

        // 2. Vérifier la limite d'emprunts (max 3 simultanés par étudiant)
        $nbEmpruntsActuels = $this->em->getRepository(Emprunt::class)
            ->createQueryBuilder('e')
            ->where('e.etudiant = :etudiant')
            ->andWhere('e.dateRetour IS NULL')
            ->setParameter('etudiant', $etudiant->getId())
            ->getQuery()
            ->getSingleScalarResult();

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
        $emprunt->setStatut('HONOREE');

        $this->em->persist($emprunt);
        $this->em->flush();

        return $emprunt;
    }

    /**
     * Enregistrer le retour d'un livre.
     */
    public function retourner(Livre $livre, Utilisateur $etudiant, Emprunt $emprunt): void
    {
        // Renseigner la date de retour
        $emprunt->setDateRetour(new DateTimeImmutable());

        // Mettre à jour le statut de l'emprunt
        $emprunt->setStatut('RENDU');

        // Incrémenter le stock du livre
        $livre = $emprunt->getLivre();
        $livre->setQuantite($livre->getQuantite() + 1);

        // Supprimer la relation emprunteur/livre (optionnel selon le modèle)
        // La réservation était déjà passée en HONOREE, on peut la supprimer ou la garder

        $this->em->flush();
    }

    /**
     * Vérifier si un étudiant peut emprunter un livre (vérification préalable).
     */
    public function peutEmprunter(Utilisateur $etudiant, Livre $livre, ?Reservation $reservation = null): array
    {
        $resultats = [];

        // Vérifier la limite d'emprunts
        $nbEmprunts = $this->em->getRepository(Emprunt::class)
            ->createQueryBuilder('e')
            ->where('e.etudiant = :etudiant')
            ->andWhere('e.dateRetour IS NULL')
            ->setParameter('etudiant', $etudiant->getId())
            ->getQuery()
            ->getSingleScalarResult();

        $resultats['emprunts_restants'] = 3 - $nbEmprunts;
        $resultats['depot_de_limite'] = $nbEmprunts >= 3;

        // Vérifier la réservation
        if (!$reservation || $reservation->getStatut() !== 'ACTIVE'
            || $reservation->getExpireLe() < new DateTimeImmutable()) {
            $resultats['reservation_invalide'] = true;
            $resultats['peuvent_reserver'] = false;
        } else {
            $resultats['reservation_invalide'] = false;
            $resultats['peuvent_reserver'] = true;
        }

        return $resultats;
    }
}