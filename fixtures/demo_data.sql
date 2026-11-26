-- Fixtures de démonstration pour la bibliothèque
-- Catégories (5)
INSERT INTO categorie (nom, description) VALUES ('Roman', 'Livres de fiction');
INSERT INTO categorie (nom, description) VALUES ('BD', 'Bandées graphiques');
INSERT INTO categorie (nom, description) VALUES ('Documentaire', 'Ouvrages documentaires');
INSERT INTO categorie (nom, description) VALUES ('Enfants', 'Littérature pour la jeunesse');
INSERT INTO categorie (nom, description) VALUES ('Sciences', 'Ouvrages scientifiques');

-- Éditeurs (4)
INSERT INTO editeur (nom, adresse, ville, code_postale, pays) VALUES ('Éditions Le Livre', '1 Rue des Livres', 'Paris', '75001', 'France');
INSERT INTO editeur (nom, adresse, ville, code_postale, pays) VALUES ('Éditions Atlas', '2 Avenue Atlas', 'Lyon', '69000', 'France');
INSERT INTO editeur (nom, adresse, ville, code_postale, pays) VALUES ('Presses Universitaires', '3 Boulevard PU', 'Bordeaux', '33000', 'France');
INSERT INTO editeur (nom, adresse, ville, code_postale, pays) VALUES ('Éditions Vuibert', '4 Chemin Vuibert', 'Rennes', '35000', 'France');

-- Auteurs (10)
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Hugo', 'Victor', 'Auteur français du XIXe siècle');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Rowling', 'J.-K.', 'Auteure britannique de fantasy');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Camus', 'Albert', 'Auteur français du XXe siècle');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Tournier', 'Michel', 'Auteur français');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Tolkien', 'J.R.R.', 'Auteur britannique de fantasy');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Assouline', 'Pierre', 'Critique littéraire');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Curie', 'Marie', 'Scientifique');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('King', 'Stephen', 'Auteur américain de horreur');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Orwell', 'George', 'Auteur britannique');
INSERT INTO auteur (nom, prenom, biographie) VALUES ('Christie', 'Agatha', 'Auteure de polars');

-- Livres (25)
INSERT INTO livre (titre, isbn, annee_publication, resume, quantite, categorie_id, editeur_id) VALUES ('Le Comte de Monte-Cristo', '0140430071', 1845, 'Histoire demagination et de vengeance', 5, 1, 1);
INSERT INTO livre (titre, isbn, annee_publication, resume, quantite, categorie_id, editeur_id) VALUES ('Les Miserables', '0140449117', 1862, 'Le chef-doeuvre de Victor Hugo', 3, 1, 1);
INSERT INTO livre (titre, isbn, annee_publication, resume, quantite, categorie_id, editeur_id) VALUES ('Harry Potter a l', '2013040093', 1997, 'Le premier tome des aventures de Harry Potter', 8, 2, 2);
-- Continuer avec plus de livres...