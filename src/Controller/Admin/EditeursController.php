<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\Editeur;
use App\Repository\EditeurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/editeurs')]
class EditeursController extends AbstractController
{
    public function __construct(private EntityManagerInterface $em) {}

    #[Route('', name: 'app_admin_editeurs')]
    public function index(EditeurRepository $repo): Response
    {
        return $this->render('admin/editeurs/index.html.twig', [
            'editeurs' => $repo->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_admin_editeurs_new')]
    public function new(Request $request): Response
    {
        $editeur = new Editeur();
        $form = $this->createFormBuilder($editeur)
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('adresse', TextType::class, ['label' => 'Adresse', 'required' => false])
            ->add('ville', TextType::class, ['label' => 'Ville', 'required' => false])
            ->add('codePostale', TextType::class, ['label' => 'Code postal', 'required' => false])
            ->add('pays', TextType::class, ['label' => 'Pays', 'required' => false])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->persist($editeur);
            $this->em->flush();
            $this->addFlash('success', 'Éditeur ajouté avec succès.');
            return $this->redirectToRoute('app_admin_editeurs');
        }

        return $this->render('admin/editeurs/form.html.twig', [
            'form' => $form->createView(),
            'titre_page' => 'Nouvel éditeur',
        ]);
    }

    #[Route('/{id}/edit', name: 'app_admin_editeurs_edit')]
    public function edit(Editeur $editeur, Request $request): Response
    {
        $form = $this->createFormBuilder($editeur)
            ->add('nom', TextType::class, ['label' => 'Nom'])
            ->add('adresse', TextType::class, ['label' => 'Adresse', 'required' => false])
            ->add('ville', TextType::class, ['label' => 'Ville', 'required' => false])
            ->add('codePostale', TextType::class, ['label' => 'Code postal', 'required' => false])
            ->add('pays', TextType::class, ['label' => 'Pays', 'required' => false])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->em->flush();
            $this->addFlash('success', 'Éditeur modifié avec succès.');
            return $this->redirectToRoute('app_admin_editeurs');
        }

        return $this->render('admin/editeurs/form.html.twig', [
            'form' => $form->createView(),
            'titre_page' => 'Modifier l\'éditeur',
        ]);
    }

    #[Route('/{id}/delete', name: 'app_admin_editeurs_delete', methods: ['POST'])]
    public function delete(Editeur $editeur, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('delete-editeur-' . $editeur->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $this->em->remove($editeur);
        $this->em->flush();
        $this->addFlash('success', 'Éditeur supprimé avec succès.');
        return $this->redirectToRoute('app_admin_editeurs');
    }
}
