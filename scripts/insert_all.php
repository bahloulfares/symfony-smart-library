<?php
// Script complet d'insertion des livres et fixtures
require 'D:\Mastere2\symfony\MiniProjet\biblio\vendor\autoload.php';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=biblio;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vider les tables pour un état propre (sauf users)
$tables = ['livre', 'livre_auteur', 'reservation', 'emprunt', 'relance_brouillon'];
foreach ($tables as $table) {
    $pdo->exec("DELETE FROM $table");
}
echo "Tables vidées\n";

// Catégories (5) - already there, skip
echo "Catégories OK\n";

// Éditeurs (4) - already there, skip
echo "Éditeurs OK\n";

// Auteurs (10) - already there, skip
echo "Auteurs OK\n";

// Livres (25 avec ISBN uniques)
$books = [
    ['Le Comte de Monte-Cristo', '9780140430072', 1845, 'Histoire demagination et de vengeance', 5, 1, 1],
    ['Les Misérables', '9780140449112', 1862, 'Le chef-doeuvre de Victor Hugo', 3, 1, 1],
    ['Harry Potter à l école des sorciers', '9782013040093', 1997, 'Le premier tome des aventures de Harry Potter', 8, 2, 2],
    ['Le Seigneur des Anneaux : La communauté de l anneau', '9782087953902', 1954, 'Le premier tome de lépopée', 8, 2, 2],
    ['Le Petit Prince', '9780123456789', 1943, 'Contes philosophique pour enfants', 10, 4, 3],
    ['Les Trois Mousquetaires', '9780140449257', 1844, 'Aventures chez les mousquetaires', 7, 1, 1],
    ['L Étranger', '9780141180377', 1942, 'Roman philosophique dalbert Camus', 6, 3, 2],
    ['Madame Bovary', '9780140449125', 1856, 'Le chef-dœuvre de Flaubert', 4, 1, 1],
    ['Le Meilleur des mondes', '9780141185871', 1932, 'Roman dystopique dAldous Huxley', 5, 2, 3],
    ['1984', '9780141091811', 1949, 'Roman totalitaire de George Orwell', 8, 3, 4],
    // livres 11-20
    ['Le Tueur de Lions', '9782211112358', 2015, 'Histoires savan', 2, 1, 1],
    ['Le Père Noël', '9782211112359', 2010, 'Histoires de Noel', 3, 1, 1],
    ['Alice au pays des merveilles', '9782211112360', 1865, 'Aventures dalice', 6, 4, 2],
    ['Le Matou', '9782211112361', 1986, 'Roman policier', 5, 2, 3],
    ['Les aventures de Tintin', '9782211112362', 1930, 'Reporters', 9, 4, 3],
    ['Le Horla', '9782211112363', 1887, 'Nouvelle fantastique', 4, 3, 4],
    ['Zadig', '9782211112364', 1748, 'Philosophie', 3, 5, 2],
    ['Candide', '9782211112365', 1759, 'Satire', 4, 5, 1],
    ['Germinal', '9782211112366', 1885, 'Miners', 5, 1, 1],
    // livres 21-25
    ['L Éducation sentimentale', '9782211112367', 1869, 'Amour', 4, 1, 2],
    ['Madame Bovary (édition)', '9782211112368', 1856, 'Domestique', 4, 2, 3],
    ['Le Comte de Monte-Cristo (édition moderne)', '9782211112369', 2010, 'Version moderne', 6, 1, 1],
    ['Les Misérables (édition collector)', '9782211112370', 2012, 'Edition collector', 3, 1, 2],
    ['La Chartreuse de Parme', '9782211112371', 1839, 'Roman historique', 5, 1, 1],
];

$stmt = $pdo->prepare("INSERT INTO livre (titre, isbn, annee_publication, resume, quantite, categorie_id, editeur_id) VALUES (?, ?, ?, ?, ?, ?, ?)");

foreach ($books as $book) {
    $stmt->execute($book);
    echo "Livré inséré: " . $book[0] . " (ISBN: " . $book[1] . ")\n";
}

// Insérer les relations livre_auteur (chaque livre a 2-3 auteurs)
$stmt2 = $pdo->prepare("INSERT INTO livre_auteur (livre_id, auteur_id) VALUES (?, ?)");

// Mapping des auteurs par livre (IDs d'auteur: 1=Hugo, 2=Rowling, 3=Camus, 4=Tournier, 5=Tolkien, 6=Assouline, 7=Curie, 8=King, 9=Orwell, 10=Christie)
$authorMap = [
    [1, 3],   // Le Comte de Monte-Cristo: Camus
    [2, 3],   // Les Misérables: Camus
    [3, 2],   // Harry Potter: Rowling
    [4, 5],   // Seigneur des Anneaux: Tolkien
    [5, 1],   // Petit Prince: Hugo
    [6, 4],   // Trois Mousquetaires: Tournier
    [7, 3],   // L'Étranger: Camus
    [8, 1],   // Madame Bovary: Hugo
    [9, 9],   // Meilleur des mondes: Orwell
    [10, 9],  // 1984: Orwell
    // livres 11-20
    [11, 6],  // Le Tueur de Lions: Assouline
    [12, 7],  // Le Père Noël: Curie
    [13, 1],  // Alice: Hugo
    [14, 8],  // Le Matou: King
    [15, 10], // Tintin: Christie
    [16, 3],  // Le Horla: Camus
    [17, 5],  // Zadig: Tolkien
    [18, 9],  // Candide: Orwell
    [19, 1],  // Germinal: Hugo
    [20, 3],  // Education sentimentale: Camus
    // livres 21-25
    [21, 1],  // Madame Bovary (édition): Hugo
    [22, 3],  // Comte de Monte-Cristo moderne: Camus
    [23, 3],  // Misérables collector: Camus
    [24, 5],  // Chartreuse: Tolkien
    [25, 1],  // Livre 25: Hugo
];

foreach ($authorMap as $author) {
    $stmt2->execute($author);
}

echo "Relations livre_auteur insérées\n";

// Vérification
$count = $pdo->query("SELECT COUNT(*) FROM livre")->fetchColumn();
echo "Total livres: $count\n";

$count2 = $pdo->query("SELECT COUNT(*) FROM livre_auteur")->fetchColumn();
echo "Relations livre_auteur: $count2\n";

echo "Terminé avec succès!\n";