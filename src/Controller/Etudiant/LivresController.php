<?php

namespace App\Controller\Etudiant;

use App\Entity\Livre;
use App\Repository\LivreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LivresController extends AbstractController
{
    #[Route('/etudiant/livres', name: 'app_etudiant_livres', requirements: ['role' => 'ROLE_ETUDIANT'])]
    public function index(LivreRepository $repo, Request $request): Response
    {
        $categorie = $request->query->get('categorie');
        $auteur = $request->query->get('auteur');
        $editeur = $request->query->get('editeur');

        $query = $repo->createQueryBuilder('l');

        if ($categorie) {
            $query->andWhere('l.categorie = :cat')
                ->setParameter('cat', $categorie);
        }
        if ($auteur) {
            $query->andWhere('l IN SELECT la.auteur FROM App\Entity\LivreAuteur la WHERE la.auteur.nom LIKE :nom OR la.auteur.prenom LIKE :prenom')
                ->setParameter('nom', '%' . $auteur . '%')
                ->setParameter('prenom', '%' . $auteur . '%');
        }
        if ($editeur) {
            $query->andWhere('l.editeur = :ed')
                ->setParameter('ed', $editeur);
        }

        $livres = $query->getQuery()->getResult();

        return $this->render('etudiant/livres.html.twig', [
            'livres' => $livres,
            'categorieChoisie' => $categorie,
            'auteurChoisi' => $auteur,
            'editeurChoisi' => $editeur,
        ]);
    }
}