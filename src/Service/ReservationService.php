<?php

namespace App\Service;

use App\Entity\Livre;
use App\Entity\Utilisateur;
use App\Entity\Reservation;
use Doctrine\ORM\EntityManagerInterface;
use DateTimeImmutable;

class ReservationService
{
    public function __construct(private EntityManagerInterface $em) {}

    /**
     * Réserver un livre pour un étudiant.
     * Réservation possible uniquement si le livre a des exemplaires dispo ET qu'il n'y a pas déjà de réservation ACTIVE.
     */
    public function reserver(Livre $livre, Utilisateur $etudiant): Reservation
    {
        // Vérifier qu'il n'y a pas déjà une réservation ACTIVE pour ce couple (étudiant, livre)
        $existing = $this->em->getRepository(Reservation::class)
            ->findOneBy(['livre' => $livre, 'etudiant' => $etudiant, 'statut' => 'ACTIVE']);

        if ($existing) {
            throw new \DomainException('Vous avez déjà une réservation active pour ce livre.');
        }

        // Vérifier la disponibilité : stock - réservations ACTIVE - emprunts non retournés
        $disponible = $this->calculerDisponibilite($livre);
        if ($disponible <= 0) {
            throw new \DomainException('Stock insuffisant pour réserver ce livre.');
        }

        $reservation = new Reservation();
        $reservation->setLivre($livre);
        $reservation->setEtudiant($etudiant);
        $reservation->setStatut('ACTIVE');
        // La réservation expire dans 24h
        $reservation->setExpireLe(new DateTimeImmutable('+24 hours'));
        $reservation->setCreLe(new DateTimeImmutable());

        $this->em->persist($reservation);
        $this->em->flush();

        return $reservation;
    }

    /**
     * Annuler une réservation.
     */
    public function annuler(Reservation $reservation): void
    {
        $reservation->setStatut('ANNULEE');
        // Rendre le stock
        $livre = $reservation->getLivre();
        $livre->setQuantite($livre->getQuantite() + 1);
        $this->em->flush();
    }

    /**
     * Calculer le nombre d'exemplaires disponibles d'un livre.
     * disponible = quantité - (réservations ACTIVE) - (emprunts non retournés)
     */
    public function calculerDisponibilite(Livre $livre): int
    {
        $qb = $this->em->createQueryBuilder()
            ->select('SUM(l.quantite) as total_quantite')
            ->from(Livre::class, 'l')
            ->where('l.id = :id')
            ->setParameter('id', $livre->getId());

        $total_quantite = $qb->getQuery()->getSingleScalarResult();

        // Compter les réservations ACTIVE pour ce livre
        $reservationsActives = $this->em->getRepository(Reservation::class)
            ->createQueryBuilder('r')
            ->select('COUNT(r.id)')
            ->where('r.livre = :id')
            ->andWhere('r.statut = :actif')
            ->setParameter('id', $livre->getId())
            ->setParameter('actif', 'ACTIVE')
            ->getQuery()
            ->getSingleScalarResult();

        // Compter les emprunts non retournés pour ce livre
        $empruntsNonRetournes = $this->em->getRepository(\App\Entity\Emprunt::class)
            ->createQueryBuilder('e')
            ->select('COUNT(e.id)')
            ->where('e.livre = :id')
            ->andWhere('e.dateRetour IS NULL')
            ->setParameter('id', $livre->getId())
            ->getQuery()
            ->getSingleScalarResult();

        $disponibilite = ($total_quantite ? (int)$total_quantite : 0) - $reservationsActives - $empruntsNonRetournes;

        return $disponibilite > 0 ? $disponibilite : 0;
    }

    /**
     * Expirer les réservations de plus de 24h.
     * Doit être appelé par la commande planifiée app:reservations:expirer
     */
    public function expirerReservationsEnRetard(): int
    {
        $now = new DateTimeImmutable();
        $reservations = $this->em->getRepository(Reservation::class)
            ->createQueryBuilder('r')
            ->where('r.statut = :actif')
            ->andWhere('r.expireLe < :now')
            ->setParameter('actif', 'ACTIF')
            ->setParameter('now', $now)
            ->getQuery()
            ->getResult();

        $count = 0;
        foreach ($reservations as $reservation) {
            $this->annuler($reservation);
            $count++;
        }

        return $count;
    }
}