<?php
// Script d'insertion des fixtures de démonstration
// Exécution : php bin/console fixtures:load ou directement via mysql

$host = '127.0.0.1';
$db = 'biblio';
$user = 'root';
$pass = '';

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Catégories
$stmt = $pdo->exec("INSERT INTO categorie (nom, description) VALUES ('Roman', 'Livres de fiction')");
echo "Catégories insérées\n";