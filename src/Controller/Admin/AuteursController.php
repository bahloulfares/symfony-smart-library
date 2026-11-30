<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Auteur;
use App\Repository\AuteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/auteurs')]
class AuteursController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('', name: 'app_admin_auteurs')]
    public function index(AuteurRepository $repo): Response
    {
        return $this->render('admin/auteurs/index.html.twig', [
            'auteurs' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_auteurs_new')]
    public function new(Request $request): Response
    {
        $auteur = new Auteur();
        $form = $this->createFormBuilder($auteur)
            ->add('prenom', TextType::class, ['label' => 'Prénom'])
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('biographie', TextareaType::class, ['label' => 'Biographie', 'required' => false])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($auteur);
            $this->em->flush();
            $this->addFlash('success', 'Auteur ajouté avec succès.');
            return $this->redirectToRoute('app_admin_auteurs');
        }

        return $this->render('admin/auteurs/form.html.twig', [
            'form' => $form->createView(),
            'titre_page' => 'Nouvel auteur',
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_auteurs_edit')]
    public function edit(Auteur $auteur, Request $request): Response
    {
        $form = $this->createFormBuilder($auteur)
            ->add('prenom', TextType::class, ['label' => 'Prénom'])
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('biographie', TextareaType::class, ['label' => 'Biographie', 'required' => false])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            $this->addFlash('success', 'Auteur modifié avec succès.');
            return $this->redirectToRoute('app_admin_auteurs');
        }

        return $this->render('admin/auteurs/form.html.twig', [
            'form' => $form->createView(),
            'titre_page' => 'Modifier l\'auteur',
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_auteurs_delete', methods: ['POST'])]
    public function delete(Auteur $auteur, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete-auteur-' . $auteur->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $this->em->remove($auteur);
        $this->em->flush();
        $this->addFlash('success', 'Auteur supprimé avec succès.');
        return $this->redirectToRoute('app_admin_auteurs');
    }
}
