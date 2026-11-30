<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class UtilisateursController extends AbstractController
{
    #[Route('/utilisateurs', name: 'app_admin_utilisateurs')]
    public function index(UserRepository $repo): Response
    {
        return $this->render('admin/utilisateurs/index.html.twig', [
            'utilisateurs' => $repo->findAll(),
        ]);
    }
}
