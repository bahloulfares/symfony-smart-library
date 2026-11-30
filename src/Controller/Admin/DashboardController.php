<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Repository\EmpruntRepository;
use App\Repository\LivreRepository;
use App\Repository\RelanceBrouillonRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class DashboardController extends AbstractController
{
    #[Route('', name: 'app_admin_dashboard')]
    public function index(
        EmpruntRepository $empruntRepo,
        LivreRepository $livreRepo,
        UserRepository $userRepo,
        RelanceBrouillonRepository $relanceRepo,
    ): Response {
        return $this->render('admin/dashboard.html.twig', [
            'nb_emprunts_actifs'  => count($empruntRepo->findBy(['dateRetour' => null])),
            'nb_emprunts_retard'  => count($empruntRepo->findEnRetard()),
            'nb_livres'           => count($livreRepo->findAll()),
            'nb_utilisateurs'     => count($userRepo->findAll()),
            'nb_relances_attente' => count($relanceRepo->findEnAttente()),
        ]);
    }
}