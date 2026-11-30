<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Livre;
use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Editeur;
use App\Repository\LivreRepository;
use App\Repository\CategorieRepository;
use App\Repository\AuteurRepository;
use App\Repository\EditeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;

#[Route('/admin/livres')]
class LivresController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('', name: 'app_admin_livres')]
    public function index(LivreRepository $repo): Response
    {
        return $this->render('admin/livres/index.html.twig', [
            'livres' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_livres_new')]
    public function new(Request $request): Response
    {
        $livre = new Livre();
        $form = $this->buildForm($livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($livre);
            $this->em->flush();
            $this->addFlash('success', 'Livre créé avec succès.');
            return $this->redirectToRoute('app_admin_livres');
        }

        return $this->render('admin/livres/form.html.twig', [
            'form' => $form->createView(),
            'titre_page' => 'Nouveau livre',
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_livres_edit')]
    public function edit(Livre $livre, Request $request): Response
    {
        $form = $this->buildForm($livre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            $this->addFlash('success', 'Livre modifié avec succès.');
            return $this->redirectToRoute('app_admin_livres');
        }

        return $this->render('admin/livres/form.html.twig', [
            'form' => $form->createView(),
            'livre' => $livre,
            'titre_page' => 'Modifier : ' . $livre->getTitre(),
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_livres_delete', methods: ['POST'])]
    public function delete(Livre $livre, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete-livre-' . $livre->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $this->em->remove($livre);
        $this->em->flush();
        $this->addFlash('success', 'Livre supprimé.');
        return $this->redirectToRoute('app_admin_livres');
    }

    private function buildForm(Livre $livre)
    {
        return $this->createFormBuilder($livre)
            ->add('titre', TextType::class, ['label' => 'Titre'])
            ->add('isbn', TextType::class, ['label' => 'ISBN'])
            ->add('anneePublication', IntegerType::class, ['label' => 'Année'])
            ->add('resume', TextareaType::class, ['label' => 'Résumé', 'required' => false])
            ->add('quantite', IntegerType::class, ['label' => 'Quantité (exemplaires)'])
            ->add('categorie', EntityType::class, [
                'class' => Categorie::class,
                'choice_label' => 'nom',
                'label' => 'Catégorie',
            ])
            ->add('editeur', EntityType::class, [
                'class' => Editeur::class,
                'choice_label' => 'nom',
                'label' => 'Éditeur',
            ])
            ->add('auteurs', EntityType::class, [
                'class' => Auteur::class,
                'choice_label' => fn (Auteur $a) => trim(($a->getPrenom() ?? '') . ' ' . ($a->getNom() ?? '')),
                'multiple' => true,
                'expanded' => false,
                'label' => 'Auteurs',
            ])
            ->getForm();
    }
}
