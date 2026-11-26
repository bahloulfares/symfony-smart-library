<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/admin', name: 'app_admin_dashboard', requirements: ['role' => 'ROLE_AGENT'])]
    public function index(): Response
    {
        return new Response(
            '<h1>Tableau de bord de l\'agent</h1>' .
            '<p>Bienvenue agent. C\'est ici que vous gérez la bibliothèque.</p>' .
            '<ul>' .
            '<li><a href="/admin/categories">Gérer les catégories</a></li>' .
            '<li><a href="/admin/livres">Gérer les livres</a></li>' .
            '<li><a href="/admin/emprunts">Gérer les emprunts</a></li>' .
            '<li><a href="/admin/relances">Relances IA</a></li>' .
            '</ul>'
        );
    }
}