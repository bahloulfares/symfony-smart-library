<?php
// Script d'insertion des données de réservation/emprunt
require 'D:\Mastere2\symfony\MiniProjet\biblio\vendor\autoload.php';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=biblio;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Reservations : 2 actives, 1 expirée
// Format: statut, createle, expirele, livre_id, etudiant_id
$reservations = [
    ['ACTIVE', '2026-11-01 10:00:00', '2026-11-15 10:00:00', 1, 2],   // Réservation active pour l'étudiant 2, livre 1, expire dans 14 jours
    ['ACTIVE', '2026-11-10 14:00:00', '2026-11-24 14:00:00', 5, 4],   // Deuxième réservation active
    ['EXPIREE', '2026-10-20 09:00:00', '2026-11-01 09:00:00', 3, 1],   // Réservation expirée
];

$stmt = $pdo->prepare("INSERT INTO reservation (statut, cree_le, expire_le, livre_id, etudiant_id) VALUES (?, ?, ?, ?, ?)");

foreach ($reservations as $res) {
    $stmt->execute($res);
    echo "Réservation insérée: statut=" . $res[0] . ", livre=" . $res[3] . ", etudiant=" . $res[4] . "\n";
}

// Emprunts : 2 normaux, 2 en retard
// Format: date_emprunt, date_retour_prevue, date_retour, statut, livre_id, etudiant_id, reservation_id
$emprunts = [
    // Emprunt normal 1: livre 1, étudiant 2, reservation ACTIVE devenue HONOREE
    ['2026-11-20 10:00:00', '2026-12-04 10:00:00', NULL, 'HONORÉE', 1, 2, 1],
    // Emprunt normal 2: livre 5, étudiant 4, reservation ACTIVE devenue HONOREE
    ['2026-11-22 14:00:00', '2026-12-06 14:00:00', NULL, 'HONORÉE', 5, 4, 2],
    // Emprunt en retard 1: livre 2, étudiant 3, pas de réservation (ou expirée), en retard
    ['2026-11-01 09:00:00', '2026-11-15 09:00:00', '2026-11-20 12:00:00', 'EN RETARD', 2, 3, NULL],
    // Emprunt en retard 2: livre 4, étudiant 5, pas de réservation, en retard
    ['2026-10-25 11:00:00', '2026-11-08 11:00:00', '2026-11-25 14:00:00', 'EN RETARD', 4, 5, NULL],
];

$stmt2 = $pdo->prepare("INSERT INTO emprunt (date_emprunt, date_retour_prevue, date_retour, statut, livre_id, etudiant_id, reservation_id) VALUES (?, ?, ?, ?, ?, ?, ?)");

foreach ($emprunts as $e) {
    $stmt2->execute($e);
    echo "Emprunt inséré: livre=" . $e[4] . ", étudiant=" . $e[5] . ", statut=" . $e[3] . "\n";
}

// Insérer aussi des relances brouillon (optionnel pour l'instant)
echo "Données de démo insérées avec succès!\n";