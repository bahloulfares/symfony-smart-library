<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Constraints as Assert;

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

    /**
     * Ajouter un étudiant (ROLE_ETUDIANT).
     * Le mot de passe est saisi en clair puis haché (jamais stocké en clair).
     * CSRF automatique via le formulaire Symfony.
     */
    #[Route('/utilisateurs/new', name: 'app_admin_utilisateurs_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        UserRepository $repo,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $em,
    ): Response {
        $form = $this->createFormBuilder()
            ->add('nom', TextType::class, [
                'label' => 'Nom',
                'constraints' => [
                    new Assert\NotBlank(message: 'Le nom est obligatoire.'),
                ],
            ])
            ->add('email', EmailType::class, [
                'label' => 'Adresse email',
                'constraints' => [
                    new Assert\NotBlank(message: 'L\'adresse email est obligatoire.'),
                    new Assert\Email(message: 'Adresse email invalide.'),
                ],
            ])
            ->add('plainPassword', PasswordType::class, [
                'label' => 'Mot de passe',
                'constraints' => [
                    new Assert\NotBlank(message: 'Le mot de passe est obligatoire.'),
                    new Assert\Length(min: 8, minMessage: 'Le mot de passe doit contenir au moins 8 caractères.'),
                ],
            ])
            ->add('passwordConfirmation', PasswordType::class, [
                'label' => 'Confirmer le mot de passe',
                'constraints' => [
                    new Assert\NotBlank(message: 'La confirmation est obligatoire.'),
                ],
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = trim((string) $form->get('email')->getData());
            $plainPassword = (string) $form->get('plainPassword')->getData();
            $confirmation = (string) $form->get('passwordConfirmation')->getData();

            if ($plainPassword !== $confirmation) {
                $form->get('passwordConfirmation')->addError(
                    new FormError('La confirmation ne correspond pas au mot de passe.')
                );
            } elseif ($repo->findOneBy(['email' => $email]) !== null) {
                $form->get('email')->addError(
                    new FormError('Un compte existe déjà avec cette adresse email.')
                );
            } else {
                $user = new User();
                $user->setEmail($email);
                $user->setNom(trim((string) $form->get('nom')->getData()));
                $user->setRoles(['ROLE_ETUDIANT']);
                $user->setPassword($passwordHasher->hashPassword($user, $plainPassword));

                $em->persist($user);
                $em->flush();

                $this->addFlash('success', sprintf('Étudiant %s ajouté avec succès.', $email));

                return $this->redirectToRoute('app_admin_utilisateurs');
            }
        }

        return $this->render('admin/utilisateurs/new.html.twig', [
            'form' => $form->createView(),
            'titre_page' => 'Nouvel étudiant',
        ]);
    }
}
