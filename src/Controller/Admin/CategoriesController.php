<?php

namespace App\Controller\Admin;

use App\Entity\Categorie;
use App\Repository\CategorieRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/categories')]
class CategoriesController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('', name: 'app_admin_categories')]
    public function index(CategorieRepository $repo): Response
    {
        $categories = $repo->findAll();

        return $this->render('admin/categories.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/new', name: 'app_admin_categories_new')]
    public function new(Request $request): Response
    {
        $categorie = new Categorie();
        $form = $this->createFormBuilder($categorie)
            ->add('nom', \Symfony\Component\Form\Extension\Core\Type\TextType::class, ['label' => 'Nom'])
            ->add('description', \Symfony\Component\Form\Extension\Core\Type\TextType::class, ['label' => 'Description', 'required' => false])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($categorie);
            $this->em->flush();

            return $this->redirectToRoute('app_admin_categories');
        }

        return $this->render('admin/categories_new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_categories_edit')]
    public function edit(Categorie $categorie, Request $request): Response
    {
        $form = $this->createFormBuilder($categorie)
            ->add('nom', \Symfony\Component\Form\Extension\Core\Type\TextType::class, ['label' => 'Nom'])
            ->add('description', \Symfony\Component\Form\Extension\Core\Type\TextType::class, ['label' => 'Description', 'required' => false])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();

            return $this->redirectToRoute('app_admin_categories');
        }

        return $this->render('admin/categories_edit.html.twig', [
            'categorie' => $categorie,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_categories_delete', methods: ['POST'])]
    public function delete(Categorie $categorie, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete-cat-' . $categorie->getId(), $request->request->get('_token'))) {
            $this->addFlash('error', 'Token CSRF invalide.');
            return $this->redirectToRoute('app_admin_categories');
        }

        // Vérifier qu'aucun livre n'est lié à cette catégorie
        $count = (int) $this->em->getRepository(\App\Entity\Livre::class)
            ->createQueryBuilder('l')
            ->select('COUNT(l.id)')
            ->where('l.categorie = :cat')
            ->setParameter('cat', $categorie)
            ->getQuery()
            ->getSingleScalarResult();

        if ($count > 0) {
            $this->addFlash('error', 'Impossible de supprimer la catégorie : ' . $count . ' livre(s) sont associés.');
        } else {
            $this->em->remove($categorie);
            $this->em->flush();
            $this->addFlash('success', 'Catégorie supprimée avec succès.');
        }

        return $this->redirectToRoute('app_admin_categories');
    }
}