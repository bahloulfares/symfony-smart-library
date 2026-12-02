<?php

declare(strict_types=1);

namespace App\Command;

use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Editeur;
use App\Entity\Emprunt;
use App\Entity\Livre;
use App\Entity\RelanceBrouillon;
use App\Entity\Reservation;
use App\Entity\User;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

/**
 * Charge un jeu de données de démonstration complet et reproductible.
 *
 * Aucune dépendance à doctrine/data-fixtures : la commande fonctionne avec
 * les seuls paquets déjà présents dans le projet.
 */
#[AsCommand(
    name: 'app:demo:load',
    description: 'Réinitialise la base et charge les données de démonstration (catalogue, comptes, emprunts)'
)]
final class LoadDemoDataCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly Connection $connection,
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Chargement des données de démonstration');

        $this->purge();
        $io->text('Tables vidées.');

        $categories = $this->createCategories();
        $editeurs = $this->createEditeurs();
        $auteurs = $this->createAuteurs();
        $livres = $this->createLivres($categories, $editeurs, $auteurs);
        $users = $this->createUsers();

        $this->createMouvements($livres, $users);

        $this->em->flush();

        $io->success(sprintf(
            '%d catégories, %d éditeurs, %d auteurs, %d livres et %d utilisateurs chargés.',
            count($categories),
            count($editeurs),
            count($auteurs),
            count($livres),
            count($users),
        ));
        $io->note([
            'Agent  : agent@biblio.tn / secret123',
            'Étudiant : etudiant1@biblio.tn / secret123',
            'Un emprunt en retard est déjà présent pour tester la page « Relances IA ».',
        ]);

        return Command::SUCCESS;
    }

    /**
     * L'ordre est important à cause des clés étrangères.
     */
    private function purge(): void
    {
        $tables = [
            'relance_brouillon',
            'emprunt',
            'reservation',
            'livre_auteur',
            'livre',
            'auteur',
            'editeur',
            'categorie',
            'user',
        ];

        foreach ($tables as $table) {
            $this->connection->executeStatement(sprintf('DELETE FROM %s', $table));
        }
    }

    /** @return array<string, Categorie> */
    private function createCategories(): array
    {
        $data = [
            'roman' => ['Roman', 'Romans et récits'],
            'sf' => ['Science-fiction', 'Anticipation, fantasy et mondes imaginaires'],
            'jeunesse' => ['Jeunesse', 'Albums et littérature pour la jeunesse'],
            'philo' => ['Philosophie', 'Essais et pensée'],
            'histoire' => ['Histoire', 'Histoire et documents'],
        ];

        $categories = [];
        foreach ($data as $key => [$nom, $description]) {
            $categorie = (new Categorie())->setNom($nom)->setDescription($description);
            $this->em->persist($categorie);
            $categories[$key] = $categorie;
        }

        return $categories;
    }

    /** @return array<string, Editeur> */
    private function createEditeurs(): array
    {
        $data = [
            'gallimard' => ['Gallimard', '5 rue Sébastien Bottin, Paris', 'Paris', '75007', 'France'],
            'hatier' => ['Hatier', '8 rue d\'Assas, Paris', 'Paris', '75006', 'France'],
            'seuil' => ['Le Seuil', '7 rue Jacob, Paris', 'Paris', '75006', 'France'],
            'folio' => ['Folio', '5 rue Sébastien Bottin, Paris', 'Paris', '75007', 'France'],
        ];

        $editeurs = [];
        foreach ($data as $key => [$nom, $adresse, $ville, $cp, $pays]) {
            $editeur = (new Editeur())
                ->setNom($nom)
                ->setAdresse($adresse)
                ->setVille($ville)
                ->setCodePostale($cp)
                ->setPays($pays);
            $this->em->persist($editeur);
            $editeurs[$key] = $editeur;
        }

        return $editeurs;
    }

    /** @return array<string, Auteur> */
    private function createAuteurs(): array
    {
        $data = [
            'hugo' => ['Hugo', 'Victor', 'Écrivain français (1802-1885).'],
            'rowling' => ['Rowling', 'J. K.', 'Écrivaine britannique, autrice de Harry Potter.'],
            'camus' => ['Camus', 'Albert', 'Écrivain et philosophe français (1913-1960).'],
            'tolkien' => ['Tolkien', 'J. R. R.', 'Écrivain britannique, auteur du Seigneur des Anneaux.'],
            'orwell' => ['Orwell', 'George', 'Écrivain britannique, auteur de 1984.'],
            'exupery' => ['de Saint-Exupéry', 'Antoine', 'Écrivain et aviateur français.'],
            'dumas' => ['Dumas', 'Alexandre', 'Écrivain français (1802-1870).'],
            'flaubert' => ['Flaubert', 'Gustave', 'Écrivain français (1821-1880).'],
            'huxley' => ['Huxley', 'Aldous', 'Écrivain britannique, auteur du Meilleur des mondes.'],
            'maupassant' => ['de Maupassant', 'Guy', 'Écrivain français (1850-1893).'],
        ];

        $auteurs = [];
        foreach ($data as $key => [$nom, $prenom, $bio]) {
            $auteur = (new Auteur())->setNom($nom)->setPrenom($prenom)->setBiographie($bio);
            $this->em->persist($auteur);
            $auteurs[$key] = $auteur;
        }

        return $auteurs;
    }

    /**
     * @param array<string, Categorie> $categories
     * @param array<string, Editeur>   $editeurs
     * @param array<string, Auteur>    $auteurs
     *
     * @return array<int, Livre>
     */
    private function createLivres(array $categories, array $editeurs, array $auteurs): array
    {
        // titre, isbn, année, résumé, quantité, catégorie, éditeur, auteurs
        $data = [
            ['Les Misérables', '9782070409228', 1862, 'Le chef-d\'œuvre de Victor Hugo.', 4, 'roman', 'gallimard', ['hugo']],
            ['Le Petit Prince', '9782070612758', 1943, 'Un conte philosophique et poétique.', 6, 'jeunesse', 'folio', ['exupery']],
            ['1984', '9782070368228', 1949, 'Une dystopie sur la surveillance totale.', 3, 'sf', 'gallimard', ['orwell']],
            ['Le Comte de Monte-Cristo', '9782070413443', 1844, 'Une histoire d\'évasion et de vengeance.', 5, 'roman', 'gallimard', ['dumas']],
            ['L\'Étranger', '9782070360025', 1942, 'Un récit majeur de l\'absurde.', 4, 'philo', 'folio', ['camus']],
            ['Harry Potter à l\'école des sorciers', '9782070532262', 1997, 'Le premier tome des aventures de Harry Potter.', 5, 'jeunesse', 'hatier', ['rowling']],
            ['Le Seigneur des Anneaux : La Communauté de l\'Anneau', '9782070262872', 1954, 'Le début de l\'épopée de la Terre du Milieu.', 4, 'sf', 'folio', ['tolkien']],
            ['Madame Bovary', '9782070409273', 1857, 'Le roman réaliste de Gustave Flaubert.', 3, 'roman', 'gallimard', ['flaubert']],
            ['Le Meilleur des mondes', '9782070360426', 1932, 'Une dystopie d\'Aldous Huxley.', 2, 'sf', 'seuil', ['huxley']],
            ['Les Trois Mousquetaires', '9782070409365', 1844, 'Les aventures des mousquetaires du roi.', 4, 'histoire', 'gallimard', ['dumas']],
            ['Bouvard et Pécuchet', '9782070378872', 1881, 'Un roman inachevé de Flaubert.', 2, 'roman', 'seuil', ['flaubert']],
            ['La Peste', '9782070362284', 1947, 'Un roman de Albert Camus.', 3, 'philo', 'folio', ['camus']],
            ['Le Horla', '9782070416866', 1887, 'Une nouvelle fantastique de Maupassant.', 2, 'sf', 'folio', ['maupassant']],
        ];

        $livres = [];
        foreach ($data as [$titre, $isbn, $annee, $resume, $quantite, $catKey, $edKey, $authorKeys]) {
            $livre = (new Livre())
                ->setTitre($titre)
                ->setIsbn($isbn)
                ->setAnneePublication($annee)
                ->setResume($resume)
                ->setQuantite($quantite)
                ->setCategorie($categories[$catKey])
                ->setEditeur($editeurs[$edKey]);

            foreach ($authorKeys as $authorKey) {
                $livre->addAuteur($auteurs[$authorKey]);
            }

            $this->em->persist($livre);
            $livres[] = $livre;
        }

        return $livres;
    }

    /** @return array<string, User> */
    private function createUsers(): array
    {
        $users = [];

        $agent = new User();
        $agent->setEmail('agent@biblio.tn');
        $agent->setNom('Agent Bibliothèque');
        $agent->setRoles(['ROLE_AGENT']);
        $agent->setPassword($this->passwordHasher->hashPassword($agent, 'secret123'));
        $this->em->persist($agent);
        $users['agent'] = $agent;

        for ($i = 1; $i <= 5; $i++) {
            $etudiant = new User();
            $etudiant->setEmail(sprintf('etudiant%d@biblio.tn', $i));
            $etudiant->setNom(sprintf('Étudiant %d', $i));
            $etudiant->setRoles(['ROLE_ETUDIANT']);
            $etudiant->setPassword($this->passwordHasher->hashPassword($etudiant, 'secret123'));
            $this->em->persist($etudiant);
            $users['etudiant' . $i] = $etudiant;
        }

        return $users;
    }

    /**
     * @param array<int, Livre>     $livres
     * @param array<string, User>   $users
     */
    private function createMouvements(array $livres, array $users): void
    {
        // Réservation active à faire valoir par l'agent pour un emprunt.
        $reservation = (new Reservation())
            ->setLivre($livres[0])
            ->setEtudiant($users['etudiant1'])
            ->setStatut('ACTIVE')
            ->setCreeLe(new \DateTimeImmutable('-2 hours'))
            ->setExpireLe(new \DateTimeImmutable('+22 hours'));
        $this->em->persist($reservation);

        // Emprunt en cours, dans les délais.
        $reservation2 = (new Reservation())
            ->setLivre($livres[5])
            ->setEtudiant($users['etudiant2'])
            ->setStatut('HONOREE')
            ->setCreeLe(new \DateTimeImmutable('-5 days'))
            ->setExpireLe(new \DateTimeImmutable('-4 days'));
        $this->em->persist($reservation2);

        $empruntEnCours = (new Emprunt())
            ->setLivre($livres[5])
            ->setEtudiant($users['etudiant2'])
            ->setReservation($reservation2)
            ->setDateEmprunt(new \DateTimeImmutable('-5 days'))
            ->setDateRetourPrevue(new \DateTimeImmutable('+9 days'))
            ->setStatut('EN_COURS');
        $this->em->persist($empruntEnCours);

        // Emprunt en retard : déclenche le scénario de l'agent IA.
        $reservationRetard = (new Reservation())
            ->setLivre($livres[2])
            ->setEtudiant($users['etudiant3'])
            ->setStatut('HONOREE')
            ->setCreeLe(new \DateTimeImmutable('-25 days'))
            ->setExpireLe(new \DateTimeImmutable('-24 days'));
        $this->em->persist($reservationRetard);

        $empruntEnRetard = (new Emprunt())
            ->setLivre($livres[2])
            ->setEtudiant($users['etudiant3'])
            ->setReservation($reservationRetard)
            ->setDateEmprunt(new \DateTimeImmutable('-25 days'))
            ->setDateRetourPrevue(new \DateTimeImmutable('-11 days'))
            ->setStatut('EN_COURS');
        $this->em->persist($empruntEnRetard);

        // Emprunt déjà rendu.
        $empruntRendu = (new Emprunt())
            ->setLivre($livres[7])
            ->setEtudiant($users['etudiant4'])
            ->setDateEmprunt(new \DateTimeImmutable('-30 days'))
            ->setDateRetourPrevue(new \DateTimeImmutable('-16 days'))
            ->setDateRetour(new \DateTimeImmutable('-18 days'))
            ->setStatut('RENDU');
        $this->em->persist($empruntRendu);

        // Un brouillon de relance est déjà en attente de validation humaine.
        $brouillon = (new RelanceBrouillon())
            ->setEmprunt($empruntEnRetard)
            ->setObjet(sprintf('Rappel : retour du livre "%s" en retard de 11 jour(s)', $livres[2]->getTitre()))
            ->setCorps(sprintf(
                "Bonjour,\n\nLe livre « %s » devait être retourné le %s. Il accuse actuellement un retard.\n\nMerci de le rapporter à la bibliothèque dès que possible.\n\nCordialement,\nL'équipe de la bibliothèque — ISET Sfax",
                $livres[2]->getTitre(),
                $empruntEnRetard->getDateRetourPrevue()->format('d/m/Y'),
            ));
        $this->em->persist($brouillon);
    }
}
