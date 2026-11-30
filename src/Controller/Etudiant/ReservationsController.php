<?php

declare(strict_types=1);

namespace App\Controller\Etudiant;

use App\Entity\Livre;
use App\Entity\Reservation;
use App\Repository\LivreRepository;
use App\Repository\ReservationRepository;
use App\Service\ReservationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/etudiant')]
class ReservationsController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    /** Réserver un livre */
    #[Route('/reserver/{id}', name: 'app_etudiant_reserver', methods: ['POST'])]
    public function reserver(Livre $livre, ReservationService $service, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('reserver-' . $livre->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        try {
            $service->reserver($livre, $user);
            $this->addFlash('success', 'Réservation confirmée pour 24h.');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_etudiant_livres');
    }

    /** Mes réservations */
    #[Route('/mes-reservations', name: 'app_etudiant_reservations')]
    public function mesReservations(): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();
        $reservations = $this->em->getRepository(Reservation::class)
            ->findBy(['etudiant' => $user], ['creLe' => 'DESC']);

        return $this->render('etudiant/reservations.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    /** Annuler une réservation */
    #[Route('/reservations/{id}/annuler', name: 'app_etudiant_reservation_annuler', methods: ['POST'])]
    public function annuler(Reservation $reservation, ReservationService $service, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('annuler-' . $reservation->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($reservation->getEtudiant()->getId() !== $user->getId()) {
            throw $this->createAccessDeniedException();
        }

        $service->annuler($reservation);
        $this->addFlash('notice', 'Réservation annulée.');

        return $this->redirectToRoute('app_etudiant_reservations');
    }
}
