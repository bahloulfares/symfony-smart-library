<?php

declare(strict_types=1);

/**
 * Vérification fonctionnelle légère du mini-projet.
 *
 * Aucune dépendance à PHPUnit : le script crée une base SQLite temporaire,
 * charge un jeu minimal et exécute les règles métier principales.
 *
 * Usage : php scripts/verify_project.php
 */

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Ai\RelanceAgent;
use App\Ai\TemplateLlmClient;
use App\Entity\Auteur;
use App\Entity\Categorie;
use App\Entity\Editeur;
use App\Entity\Emprunt;
use App\Entity\Livre;
use App\Entity\RelanceBrouillon;
use App\Entity\Reservation;
use App\Entity\User;
use App\Service\EmpruntService;
use App\Service\RelanceMailer;
use App\Service\ReservationService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;

$projectDir = dirname(__DIR__);
$testDb = $projectDir . '/var/verify.db';

if (file_exists($testDb)) {
    unlink($testDb);
}

putenv('DATABASE_URL=sqlite:///' . $testDb);
$_ENV['DATABASE_URL'] = $_SERVER['DATABASE_URL'] = getenv('DATABASE_URL');

$kernel = new App\Kernel('dev', true);
$kernel->boot();

/** @var EntityManagerInterface $em */
$em = $kernel->getContainer()->get('doctrine')->getManager();

$metadata = $em->getMetadataFactory()->getAllMetadata();
(new SchemaTool($em))->createSchema($metadata);

$failures = 0;
function check(string $label, bool $condition): void
{
    global $failures;
    echo ($condition ? '  [OK] ' : '  [FAIL] ') . $label . PHP_EOL;
    if (!$condition) {
        $failures++;
    }
}

function createBook(EntityManagerInterface $em, Categorie $c, Editeur $e, Auteur $a, string $isbn, int $qty): Livre
{
    $livre = (new Livre())
        ->setTitre('Livre ' . $isbn)
        ->setIsbn($isbn)
        ->setAnneePublication(2020)
        ->setQuantite($qty)
        ->setCategorie($c)
        ->setEditeur($e);
    $livre->addAuteur($a);
    $em->persist($livre);

    return $livre;
}

function createStudent(EntityManagerInterface $em, string $email): User
{
    $user = new User();
    $user->setEmail($email)
        ->setRoles(['ROLE_ETUDIANT'])
        ->setPassword('hash-de-test');
    $em->persist($user);

    return $user;
}

echo "Vérification du mini-projet Symfony — bibliothèque\n";
echo "===================================================\n\n";

$categorie = (new Categorie())->setNom('Roman')->setDescription('Test');
$editeur = (new Editeur())->setNom('Editeur test');
$auteur = (new Auteur())->setNom('Doe')->setPrenom('John');
$em->persist($categorie);
$em->persist($editeur);
$em->persist($auteur);

$etudiant = createStudent($em, 'verify1@biblio.tn');
$autreEtudiant = createStudent($em, 'verify2@biblio.tn');
$livreA = createBook($em, $categorie, $editeur, $auteur, '9780000000001', 1);
$livreB1 = createBook($em, $categorie, $editeur, $auteur, '9780000000002', 1);
$livreB2 = createBook($em, $categorie, $editeur, $auteur, '9780000000003', 1);
$livreC = createBook($em, $categorie, $editeur, $auteur, '9780000000004', 1);
$em->flush();

$reservationService = new ReservationService($em);
$empruntService = new EmpruntService($em);

echo "1. Disponibilité et réservation\n";
$reservationA = $reservationService->reserver($livreA, $etudiant);
check('Une réservation active est créée', $reservationA->getStatut() === 'ACTIVE');
check('Disponibilité = 0 quand le seul exemplaire est réservé', $reservationService->calculerDisponibilite($livreA) === 0);

try {
    $reservationService->reserver($livreA, $autreEtudiant);
    check('Une seconde réservation est refusée', false);
} catch (DomainException) {
    check('Une seconde réservation est refusée', true);
}

echo "\n2. Emprunt et limite de 3\n";
$emprunt = $empruntService->emporter($livreA, $etudiant, $reservationA);
check('L\'emprunt est créé à partir de la réservation', $emprunt->getStatut() === 'EN_COURS');
check('La réservation passe en HONOREE', $reservationA->getStatut() === 'HONOREE');

foreach ([$livreB1, $livreB2] as $livre) {
    $reservation = $reservationService->reserver($livre, $etudiant);
    $empruntService->emporter($livre, $etudiant, $reservation);
}
check('Trois emprunts actifs maximum pour le même étudiant', $em->getRepository(Emprunt::class)->countActifsByEtudiant($etudiant->getId()) === 3);

$reservationC = $reservationService->reserver($livreC, $etudiant);
try {
    $empruntService->emporter($livreC, $etudiant, $reservationC);
    check('Le 4e emprunt est refusé (limite de 3 actifs)', false);
} catch (DomainException) {
    check('Le 4e emprunt est refusé (limite de 3 actifs)', true);
}

echo "\n3. Retour d'un livre\n";
$empruntService->retourner($livreA, $etudiant, $emprunt);
check('Le retour renseigne la date et le statut', $emprunt->getDateRetour() !== null && $emprunt->getStatut() === 'RENDU');

echo "\n4. Expiration des réservations après 24h\n";
$reservationExpiree = (new Reservation())
    ->setLivre($livreC)
    ->setEtudiant($autreEtudiant)
    ->setStatut('ACTIVE')
    ->setCreeLe(new DateTimeImmutable('-2 days'))
    ->setExpireLe(new DateTimeImmutable('-1 day'));
$em->persist($reservationExpiree);
$em->flush();

$expirees = $reservationService->expirerReservationsEnRetard();
check('La réservation de plus de 24h est annulée', $expirees >= 1 && $reservationExpiree->getStatut() === 'ANNULEE');

echo "\n5. Agent IA de relance et validation humaine\n";
$empruntRetard = (new Emprunt())
    ->setLivre($livreC)
    ->setEtudiant($autreEtudiant)
    ->setDateEmprunt(new DateTimeImmutable('-30 days'))
    ->setDateRetourPrevue(new DateTimeImmutable('-10 days'))
    ->setStatut('EN_COURS');
$em->persist($empruntRetard);
$em->flush();

$agent = new RelanceAgent(
    $em->getRepository(Emprunt::class),
    $em->getRepository(RelanceBrouillon::class),
    new TemplateLlmClient(),
    $em,
);

$nb = $agent->analyserLesRetards();
check('Un brouillon est créé pour l\'emprunt en retard', $nb === 1);
check('Le brouillon est EN_ATTENTE', $em->getRepository(RelanceBrouillon::class)->findEnAttente()[0]->getStatut() === 'EN_ATTENTE');
check('La relance n\'est pas recréée immédiatement (anti-spam)', $agent->analyserLesRetards() === 0);

$brouillon = $em->getRepository(RelanceBrouillon::class)->findEnAttente()[0];
$brouillon->setStatut('VALIDEE')->setValideLe(new DateTimeImmutable())->setValidePar($etudiant);
$mailer = new RelanceMailer($projectDir);
$path = $mailer->envoyer($brouillon);
check('La relance validée est écrite dans var/mail', is_file($path) && str_contains((string) file_get_contents($path), 'Subject:'));

$brouillon->setStatut('ENVOYEE');
$em->flush();

echo "\n6. Outils IA en lecture seule\n";
$outils = $em->getRepository(Emprunt::class)->findEnRetard();
check('L\'outil retrouve l\'emprunt en retard', count($outils) >= 1);

echo "\n";
if ($failures > 0) {
    echo sprintf("%d vérification(s) échouée(s).\n", $failures);
    exit(1);
}

echo "Toutes les vérifications sont passées.\n";
