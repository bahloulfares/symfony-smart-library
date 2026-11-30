<?php

declare(strict_types=1);

namespace App\Controller\Etudiant;

use App\Entity\Reservation;
use App\Entity\Emprunt;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/etudiant')]
class DashboardController extends AbstractController
{
    #[Route('', name: 'app_etudiant_dashboard')]
    public function index(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        $reservations = $em->getRepository(Reservation::class)
            ->findBy(['etudiant' => $user, 'statut' => 'ACTIVE']);

        $emprunts = $em->getRepository(Emprunt::class)
            ->findBy(['etudiant' => $user, 'dateRetour' => null]);

        return $this->render('etudiant/dashboard.html.twig', [
            'reservations_actives' => $reservations,
            'emprunts_en_cours'    => $emprunts,
        ]);
    }
}