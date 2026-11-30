<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Emprunt;
use App\Entity\Reservation;
use App\Entity\User;
use App\Repository\EmpruntRepository;
use App\Service\EmpruntService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class EmpruntsController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    /** Liste de tous les emprunts (actifs et rendus) et réservations actives */
    #[Route('/emprunts', name: 'app_admin_emprunts')]
    public function index(EmpruntRepository $repo): Response
    {
        $emprunts = $repo->findBy([], ['dateEmprunt' => 'DESC']);
        $reservationsActives = $this->em->getRepository(Reservation::class)
            ->findBy(['statut' => 'ACTIVE'], ['creLe' => 'DESC']);

        return $this->render('admin/emprunts/index.html.twig', [
            'emprunts' => $emprunts,
            'reservations_actives' => $reservationsActives,
        ]);
    }

    /** Livres non retournés */
    #[Route('/emprunts/en-retard', name: 'app_admin_emprunts_retard')]
    public function enRetard(EmpruntRepository $repo): Response
    {
        $emprunts = $repo->findEnRetard();
        return $this->render('admin/emprunts/retard.html.twig', ['emprunts' => $emprunts]);
    }

    /** Enregistrer un emprunt depuis une réservation active */
    #[Route('/emprunts/new/{reservationId}', name: 'app_admin_emprunt_new', methods: ['POST'])]
    public function new(int $reservationId, EmpruntService $empruntService, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('emprunt-' . $reservationId, $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $reservation = $this->em->getRepository(Reservation::class)->find($reservationId);
        if (!$reservation || $reservation->getStatut() !== 'ACTIVE') {
            $this->addFlash('error', 'Réservation introuvable ou non active.');
            return $this->redirectToRoute('app_admin_emprunts');
        }

        try {
            $emprunt = $empruntService->emporter(
                $reservation->getLivre(),
                $reservation->getEtudiant(),
                $reservation
            );
            $this->addFlash('success', 'Emprunt enregistré jusqu\'au ' . $emprunt->getDateRetourPrevue()->format('d/m/Y') . '.');
        } catch (\DomainException $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_admin_emprunts');
    }

    /** Enregistrer le retour d'un livre */
    #[Route('/emprunts/{id}/retour', name: 'app_admin_emprunt_retour', methods: ['POST'])]
    public function retour(Emprunt $emprunt, Request $request, EmpruntService $empruntService): Response
    {
        if (!$this->isCsrfTokenValid('retour-' . $emprunt->getId(), $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_admin_emprunts');
        }

        try {
            $empruntService->retourner($emprunt->getLivre(), $emprunt->getEtudiant(), $emprunt);
            $this->addFlash('success', 'Retour enregistré avec succès.');
        } catch (\Exception $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_admin_emprunts');
    }
}
