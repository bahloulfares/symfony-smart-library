<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Ai\RelanceAgent;
use App\Entity\RelanceBrouillon;
use App\Repository\RelanceBrouillonRepository;
use App\Service\RelanceMailer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/relances')]
class RelancesController extends AbstractController
{
    public function __construct(private readonly EntityManagerInterface $em)
    {
    }

    /** Page principale : liste les brouillons EN_ATTENTE et VALIDEE. */
    #[Route('', name: 'app_admin_relances')]
    public function index(RelanceBrouillonRepository $repo): Response
    {
        return $this->render('admin/relances/index.html.twig', [
            'brouillons' => $repo->findEnAttente(),
            'validees' => $repo->findBy(['statut' => 'VALIDEE'], ['creeLe' => 'DESC']),
            'envoyees' => $repo->findBy(['statut' => 'ENVOYEE'], ['creeLe' => 'DESC']),
        ]);
    }

    /**
     * Lance l'analyse des retards : l'agent IA crée des brouillons qui
     * devront être validés par un humain avant tout envoi.
     */
    #[Route('/analyser', name: 'app_admin_relances_analyser', methods: ['POST'])]
    public function analyser(Request $request, RelanceAgent $agent): Response
    {
        if (!$this->isCsrfTokenValid('analyser-relances', $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $nbCrees = $agent->analyserLesRetards();
        $message = $nbCrees > 0
            ? sprintf('%d brouillon(s) créé(s) en attente de validation.', $nbCrees)
            : 'Aucun nouveau retard à relancer (ou relance récente déjà effectuée).';

        $this->addFlash('success', $message);

        return $this->redirectToRoute('app_admin_relances');
    }

    /** L'agent relit et valide le contenu, sans encore envoyer. */
    #[Route('/{id}/valider', name: 'app_admin_relances_valider', methods: ['POST'])]
    public function valider(RelanceBrouillon $brouillon, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('valider-' . $brouillon->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        if ($brouillon->getStatut() !== 'EN_ATTENTE') {
            $this->addFlash('error', 'Ce brouillon n\'est plus en attente.');

            return $this->redirectToRoute('app_admin_relances');
        }

        $corps = $request->request->get('corps');
        if (is_string($corps) && trim($corps) !== '') {
            $brouillon->setCorps($corps);
        }

        $brouillon->setStatut('VALIDEE');
        $brouillon->setValideLe(new \DateTimeImmutable());
        $brouillon->setValidePar($this->getUser());
        $this->em->flush();

        $this->addFlash('success', 'Brouillon validé. Il peut maintenant être envoyé.');

        return $this->redirectToRoute('app_admin_relances');
    }

    /** Envoi effectif : uniquement après validation humaine. */
    #[Route('/{id}/envoyer', name: 'app_admin_relances_envoyer', methods: ['POST'])]
    public function envoyer(RelanceBrouillon $brouillon, Request $request, RelanceMailer $mailer): Response
    {
        if (!$this->isCsrfTokenValid('envoyer-' . $brouillon->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        if ($brouillon->getStatut() !== 'VALIDEE') {
            $this->addFlash('error', 'Seul un brouillon validé peut être envoyé.');

            return $this->redirectToRoute('app_admin_relances');
        }

        $path = $mailer->envoyer($brouillon);
        $brouillon->setStatut('ENVOYEE');
        $this->em->flush();

        $this->addFlash('success', 'Relance enregistrée dans ' . basename($path) . ' (var/mail).');

        return $this->redirectToRoute('app_admin_relances');
    }

    /** Rejet d'un brouillon : aucun envoi possible ensuite. */
    #[Route('/{id}/rejeter', name: 'app_admin_relances_rejeter', methods: ['POST'])]
    public function rejeter(RelanceBrouillon $brouillon, Request $request): Response
    {
        if (!$this->isCsrfTokenValid('rejeter-' . $brouillon->getId(), $request->request->get('_token'))) {
            throw $this->createAccessDeniedException('Jeton CSRF invalide.');
        }

        $brouillon->setStatut('REJETEE');
        $this->em->flush();
        $this->addFlash('notice', 'Brouillon rejeté.');

        return $this->redirectToRoute('app_admin_relances');
    }
}
