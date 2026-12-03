<?php

declare(strict_types=1);

namespace App\Controller\Etudiant;

use App\Repository\LivreRepository;
use App\Repository\CategorieRepository;
use App\Repository\EditeurRepository;
use App\Service\ReservationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/etudiant')]
class LivresController extends AbstractController
{
    #[Route('/livres', name: 'app_etudiant_livres')]
    public function index(
        LivreRepository $livreRepo,
        CategorieRepository $categorieRepo,
        EditeurRepository $editeurRepo,
        Request $request,
        ReservationService $reservationService
    ): Response {
        $categorie = $request->query->get('categorie');
        $auteur    = $request->query->get('auteur');
        $editeur   = $request->query->get('editeur');

        $livres    = $livreRepo->findBySearch($categorie, $auteur, $editeur);
        $categories = $categorieRepo->findAll();
        $editeurs   = $editeurRepo->findAll();

        $disponibilites = [];
        foreach ($livres as $livre) {
            $disponibilites[$livre->getId()] = $reservationService->calculerDisponibilite($livre);
        }

        return $this->render('etudiant/livres.html.twig', [
            'livres'        => $livres,
            'categories'    => $categories,
            'editeurs'      => $editeurs,
            'catChoisie'    => $categorie,
            'auteurChoisi'  => $auteur,
            'editeurChoisi' => $editeur,
            'disponibilites' => $disponibilites,
        ]);
    }
}
