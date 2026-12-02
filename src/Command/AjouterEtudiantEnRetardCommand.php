<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Emprunt;
use App\Entity\Livre;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Commande de TEST : ajoute un NOUVEL étudiant + un emprunt EN_COURS en retard,
 * sur la base EXISTANTE, SANS rien vider (n'appelle pas app:demo:load).
 *
 *   symfony console app:ajouter-etudiant-en-retard bahloulfares36@gmail.com
 *   symfony console app:ajouter-etudiant-en-retard mon@mail.tn secret123 --nom="Bahloul Fares" --jours=7 --livre=1
 */
#[AsCommand(
    name: 'app:ajouter-etudiant-en-retard',
    description: 'Crée un nouvel étudiant + un emprunt EN_COURS en retard (sans effacer la base).',
)]
final class AjouterEtudiantEnRetardCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('email', InputArgument::OPTIONAL, 'Email du nouvel étudiant')
            ->addArgument('password', InputArgument::OPTIONAL, 'Mot de passe (haché)', 'secret123')
            ->addOption('email', null, InputOption::VALUE_OPTIONAL, 'Email du nouvel étudiant (option nommée, alternative à l\'argument)')
            ->addOption('nom', null, InputOption::VALUE_OPTIONAL, 'Nom du nouvel étudiant')
            ->addOption('jours', null, InputOption::VALUE_OPTIONAL, 'Jours de retard', '5')
            ->addOption('livre', null, InputOption::VALUE_OPTIONAL, 'Id du livre (défaut : premier du catalogue)');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // Variable e-mail : priorité --email > argument `email` > variable d'environnement STUDENT_EMAIL.
        $email = trim((string) (
            $input->getOption('email')
            ?? $input->getArgument('email')
            ?? ($_ENV['STUDENT_EMAIL'] ?? null)
            ?? (getenv('STUDENT_EMAIL') ?: null)
            ?? ''
        ));

        if ($email === '') {
            $io->error('Aucun e-mail fourni. Utilise l\'argument, --email=..., ou la variable STUDENT_EMAIL.');

            return Command::FAILURE;
        }

        $password = (string) $input->getArgument('password');
        $nom = trim((string) ($input->getOption('nom') ?? ''));
        if ($nom === '') {
            $nom = explode('@', $email)[0];
        }
        $joursRetard = max(1, (int) $input->getOption('jours'));

        // 1) Nouvel étudiant (jamais d'effacement ; email unique).
        if ($this->em->getRepository(User::class)->findOneBy(['email' => $email]) !== null) {
            $io->error(sprintf('Un compte existe déjà avec l\'email %s.', $email));

            return Command::FAILURE;
        }

        $etudiant = new User();
        $etudiant->setEmail($email);
        $etudiant->setNom($nom);
        $etudiant->setRoles(['ROLE_ETUDIANT']);                 // + ROLE_USER automatique
        $etudiant->setPassword($this->passwordHasher->hashPassword($etudiant, $password)); // jamais en clair
        $this->em->persist($etudiant);

        // 2) Un livre du catalogue (optionnel).
        $livreOption = $input->getOption('livre');
        $livre = $livreOption !== null
            ? $this->em->getRepository(Livre::class)->find((int) $livreOption)
            : $this->em->getRepository(Livre::class)->findOneBy([], ['id' => 'ASC']);

        if ($livre === null) {
            $io->error('Aucun livre trouvé dans le catalogue.');

            return Command::FAILURE;
        }

        // 3) Emprunt EN_COURS EN RETARD (date prévue dans le passé, pas rendu, sans réservation).
        $emprunt = new Emprunt();
        $emprunt->setEtudiant($etudiant);
        $emprunt->setLivre($livre);
        $emprunt->setDateEmprunt(new \DateTimeImmutable(sprintf('-%d days', $joursRetard + 14)));
        $emprunt->setDateRetourPrevue(new \DateTimeImmutable(sprintf('-%d days', $joursRetard)));
        // dateRetour reste null
        $emprunt->setStatut('EN_COURS');
        // réservation : nullable (non requise pour tester l'agent IA)
        $this->em->persist($emprunt);

        // 4) Tout enregistrer SANS rien vider.
        $this->em->flush();

        $io->success(sprintf(
            'Étudiant %s (id=%d) + emprunt EN_COURS en retard (id=%d, livre=%s, %d j de retard) créés. Base NON vidée.',
            $email,
            (int) $etudiant->getId(),
            (int) $emprunt->getId(),
            $livre->getTitre(),
            $joursRetard,
        ));
        $io->note([
            'Mot de passe étudiant : celui fourni (haché en base, non affiché).',
            'Ensuite : /admin/relances → Analyser → Valider → Envoyer.',
            'Pense à : php bin/console cache:clear si besoin.',
        ]);

        return Command::SUCCESS;
    }
}
