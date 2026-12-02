<?php
// Script d'insertion des utilisateurs
require 'D:\Mastere2\symfony\MiniProjet\biblio\vendor\autoload.php';

$password = 'secret123';
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

$pdo = new PDO('mysql:host=127.0.0.1;dbname=biblio;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Insert agent
$stmt = $pdo->prepare("INSERT INTO user (email, roles, password) VALUES (:email, :roles, :password)");
$stmt->execute([
    'email' => 'agent@biblio.tn',
    'roles' => json_encode(['ROLE_AGENT']),
    'password' => $hashedPassword,
]);
echo "Agent inséré\n";

// Insert 5 étudiants
$students = [
    'etudiant1@biblio.tn',
    'etudiant2@biblio.tn', 
    'etudiant3@biblio.tn',
    'etudiant4@biblio.tn',
    'etudiant5@biblio.tn',
];

foreach ($students as $email) {
    $stmt->execute([
        'email' => $email,
        'roles' => json_encode(['ROLE_ETUDIANT']),
        'password' => $hashedPassword,
    ]);
    echo "Étudiant $email inséré\n";
}

echo "Tous les utilisateurs ont été insérés avec le mot de passe : $password\n";