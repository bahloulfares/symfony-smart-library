<?php
// Script d'insertion de livres supplémentaires
require 'D:\Mastere2\symfony\MiniProjet\biblio\vendor\autoload.php';

$pdo = new PDO('mysql:host=127.0.0.1;dbname=biblio;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$books = [
    ['Le Comte de Monte-Cristo', '0140430071', 1845, 'Histoire demagination et de vengeance', 5, 1, 1],
    ['Les Misérables', '0140449117', 1862, 'Le chef-doeuvre de Victor Hugo', 3, 1, 1],
    ['Harry Potter à l école des sorciers', '2013040093', 1997, 'Le premier tome des aventures de Harry Potter', 8, 2, 2],
    ['Le Seigneur des Anneaux : La communauté de l anneau', '2087953902', 1954, 'Le premier tome de lépopée', 8, 2, 2],
    ['Le Petit Prince', '0123456789', 1943, 'Contes philosophique pour enfants', 10, 4, 3],
    ['Les Trois Mousquetaires', '0140449257', 1844, 'Aventures chez les mousquetaires', 7, 1, 1],
    ['L Étranger', '0141180377', 1942, 'Roman philosophique dalbert Camus', 6, 3, 2],
    ['Madame Bovary', '0140449125', 1856, 'Le chef-dœuvre de Flaubert', 4, 1, 1],
    ['Le Meilleur des mondes', '0141185871', 1932, 'Roman dystopique dAldous Huxley', 5, 2, 3],
    ['1984', '0141091811', 1949, 'Roman totalitaire de George Orwell', 8, 3, 4],
    ['Le Tueur de Lions', '9782211112345', 2015, 'Histoires savan', 2, 1, 1],
    ['Le Père noël', '9782211112346', 2010, 'Histoires de Noel', 3, 1, 1],
    ['Alice au pays des merveilles', '9782211112347', 1865, 'Aventures dalice', 6, 4, 2],
    ['Le Matou', '9782211112348', 1986, 'Roman policier', 5, 2, 3],
    ['Les aventures de Tintin', '9782211112349', 1930, 'Reporters', 9, 4, 3],
    ['Le Horla', '9782211112350', 1887, 'Nouvelle fantastique', 4, 3, 4],
    ['Zadig', '9782211112351', 1748, 'Philosophie', 3, 5, 2],
    ['Candide', '9782211112352', 1759, 'Satire', 4, 5, 1],
    ['Germinal', '9782211112353', 1885, 'Miners', 5, 1, 1],
    ['L Éducation sentimentale', '9782211112354', 1869, 'Amour', 4, 1, 2],
    ['Madame Bovary', '9782211112355', 1856, 'Domestique', 4, 2, 3],
    ['Le Comte de Monte-Cristo (édition moderne)', '9782211112356', 2010, 'Version moderne', 6, 1, 1],
    ['Les Misérables (édition collector)', '9782211112357', 2012, 'Edition collector', 3, 1, 2],
];

$stmt = $pdo->prepare("INSERT INTO livre (titre, isbn, annee_publication, resume, quantite, categorie_id, editeur_id) VALUES (?, ?, ?, ?, ?, ?, ?)");

foreach ($books as $book) {
    $stmt->execute($book);
    echo "Livré inséré: " . $book[0] . "\n";
}

echo "Terminé. Total livres should be now 22.\n";