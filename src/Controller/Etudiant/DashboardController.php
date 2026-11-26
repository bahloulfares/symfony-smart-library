<?php

namespace App\Controller\Etudiant;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/etudiant', name: 'app_etudiant_dashboard', requirements: ['role' => 'ROLE_ETUDIANT'])]
    public function index(): Response
    {
        return new Response(
            '<h1>Espace étudiant</h1>' .
            '<p>Bienvenue étudiant.</p>' .
            '<ul>' .
            '<li><a href="/etudiant/livres">Liste des livres</a></li>' .
            '<li><a href="/etudiant/rechercher">Rechercher un livre</a></li>' .
            '</ul>'
        );
    }
}