<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SecurityController extends AbstractController
{
    #[Route('/login', name: 'app_login')]
    public function login(): Response
    {
        // Si l'utilisateur est déjà connecté, on l'emmène au tableau de bord
        if ($this->getUser()) {
            return $this->redirectToRoute('app_admin_dashboard');
        }

        return new Response(
            '<html><body><h1>Connexion</h1>' .
            '<p>Bienvenue sur la bibliothèque.</p>' .
            '</body></html>'
        );
    }

    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Cette méthode est appelée par le système de déconnexion de Symfony
    }
}