<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Schéma initial de la bibliothèque.
 *
 * Les tables sont créées sans dépendance de plateforme afin de fonctionner
 * aussi bien avec SQLite (démo locale) qu'avec MySQL/MariaDB (XAMPP).
 */
final class Version20261126090000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création du schéma de la bibliothèque (catalogue, réservations, emprunts, relances, utilisateurs)';
    }

    public function up(Schema $schema): void
    {
        // Utilisateurs (agent + étudiants)
        $user = $schema->createTable('user');
        $user->addColumn('id', 'integer', ['autoincrement' => true]);
        $user->setPrimaryKey(['id']);
        $user->addColumn('email', 'string', ['length' => 180]);
        $user->addColumn('roles', 'json');
        $user->addColumn('password', 'string', ['length' => 255]);
        $user->addUniqueIndex(['email'], 'UNIQ_IDENTIFIER_EMAIL');

        // Catégories
        $categorie = $schema->createTable('categorie');
        $categorie->addColumn('id', 'integer', ['autoincrement' => true]);
        $categorie->setPrimaryKey(['id']);
        $categorie->addColumn('nom', 'string', ['length' => 100]);
        $categorie->addColumn('description', 'string', ['length' => 255, 'notnull' => false]);
        $categorie->addUniqueIndex(['nom'], 'UNIQ_497DD6346C6E55B5');

        // Éditeurs
        $editeur = $schema->createTable('editeur');
        $editeur->addColumn('id', 'integer', ['autoincrement' => true]);
        $editeur->setPrimaryKey(['id']);
        $editeur->addColumn('nom', 'string', ['length' => 100]);
        $editeur->addColumn('adresse', 'string', ['length' => 255, 'notnull' => false]);
        $editeur->addColumn('ville', 'string', ['length' => 255, 'notnull' => false]);
        $editeur->addColumn('code_postale', 'string', ['length' => 20, 'notnull' => false]);
        $editeur->addColumn('pays', 'string', ['length' => 30, 'notnull' => false]);

        // Auteurs
        $auteur = $schema->createTable('auteur');
        $auteur->addColumn('id', 'integer', ['autoincrement' => true]);
        $auteur->setPrimaryKey(['id']);
        $auteur->addColumn('nom', 'string', ['length' => 100]);
        $auteur->addColumn('prenom', 'string', ['length' => 100]);
        $auteur->addColumn('biographie', 'text', ['notnull' => false]);

        // Livres
        $livre = $schema->createTable('livre');
        $livre->addColumn('id', 'integer', ['autoincrement' => true]);
        $livre->setPrimaryKey(['id']);
        $livre->addColumn('titre', 'string', ['length' => 200]);
        $livre->addColumn('isbn', 'string', ['length' => 13]);
        $livre->addColumn('annee_publication', 'integer');
        $livre->addColumn('resume', 'text', ['notnull' => false]);
        $livre->addColumn('quantite', 'integer');
        $livre->addColumn('categorie_id', 'integer');
        $livre->addColumn('editeur_id', 'integer');
        $livre->addUniqueIndex(['isbn'], 'UNIQ_AC634F99CC1CF4E6');
        $livre->addForeignKeyConstraint('categorie', ['categorie_id'], ['id'], ['onDelete' => 'RESTRICT', 'onUpdate' => 'NO ACTION', 'name' => 'FK_AC634F99BCF5E72D']);
        $livre->addForeignKeyConstraint('editeur', ['editeur_id'], ['id'], ['onDelete' => 'RESTRICT', 'onUpdate' => 'NO ACTION', 'name' => 'FK_AC634F993375BD21']);
        $livre->addIndex(['categorie_id'], 'IDX_AC634F99BCF5E72D');
        $livre->addIndex(['editeur_id'], 'IDX_AC634F993375BD21');

        // Table de liaison livre <=> auteur
        $livreAuteur = $schema->createTable('livre_auteur');
        $livreAuteur->addColumn('livre_id', 'integer');
        $livreAuteur->addColumn('auteur_id', 'integer');
        $livreAuteur->setPrimaryKey(['livre_id', 'auteur_id']);
        $livreAuteur->addForeignKeyConstraint('livre', ['livre_id'], ['id'], ['onDelete' => 'CASCADE']);
        $livreAuteur->addForeignKeyConstraint('auteur', ['auteur_id'], ['id'], ['onDelete' => 'CASCADE']);

        // Réservations
        $reservation = $schema->createTable('reservation');
        $reservation->addColumn('id', 'integer', ['autoincrement' => true]);
        $reservation->setPrimaryKey(['id']);
        $reservation->addColumn('statut', 'string', ['length' => 20]);
        $reservation->addColumn('cree_le', 'datetime');
        $reservation->addColumn('expire_le', 'datetime');
        $reservation->addColumn('livre_id', 'integer');
        $reservation->addColumn('etudiant_id', 'integer');
        $reservation->addForeignKeyConstraint('livre', ['livre_id'], ['id'], ['name' => 'FK_42C8495537D925CB']);
        $reservation->addForeignKeyConstraint('user', ['etudiant_id'], ['id'], ['name' => 'FK_42C84955DDEAB1A3']);
        $reservation->addIndex(['livre_id'], 'IDX_42C8495537D925CB');
        $reservation->addIndex(['etudiant_id'], 'IDX_42C84955DDEAB1A3');

        // Emprunts
        $emprunt = $schema->createTable('emprunt');
        $emprunt->addColumn('id', 'integer', ['autoincrement' => true]);
        $emprunt->setPrimaryKey(['id']);
        $emprunt->addColumn('date_emprunt', 'datetime');
        $emprunt->addColumn('date_retour_prevue', 'datetime');
        $emprunt->addColumn('date_retour', 'datetime', ['notnull' => false]);
        $emprunt->addColumn('statut', 'string', ['length' => 20]);
        $emprunt->addColumn('livre_id', 'integer');
        $emprunt->addColumn('etudiant_id', 'integer');
        $emprunt->addColumn('reservation_id', 'integer', ['notnull' => false]);
        $emprunt->addForeignKeyConstraint('livre', ['livre_id'], ['id'], ['name' => 'FK_364071D737D925CB']);
        $emprunt->addForeignKeyConstraint('user', ['etudiant_id'], ['id'], ['name' => 'FK_364071D7DDEAB1A3']);
        $emprunt->addForeignKeyConstraint('reservation', ['reservation_id'], ['id'], ['name' => 'FK_364071D7B83297E7']);
        $emprunt->addIndex(['livre_id'], 'IDX_364071D737D925CB');
        $emprunt->addIndex(['etudiant_id'], 'IDX_364071D7DDEAB1A3');
        $emprunt->addIndex(['reservation_id'], 'IDX_364071D7B83297E7');

        // Brouillons de relance générés par l'agent IA
        $relance = $schema->createTable('relance_brouillon');
        $relance->addColumn('id', 'integer', ['autoincrement' => true]);
        $relance->setPrimaryKey(['id']);
        $relance->addColumn('emprunt_id', 'integer');
        $relance->addColumn('objet', 'string', ['length' => 255]);
        $relance->addColumn('corps', 'text');
        $relance->addColumn('statut', 'string', ['length' => 20]);
        $relance->addColumn('cree_le', 'datetime');
        $relance->addColumn('valide_le', 'datetime', ['notnull' => false]);
        $relance->addColumn('valide_par_id', 'integer', ['notnull' => false]);
        $relance->addForeignKeyConstraint('emprunt', ['emprunt_id'], ['id'], ['name' => 'FK_B8A2392CAE7FEF94']);
        $relance->addForeignKeyConstraint('user', ['valide_par_id'], ['id'], ['name' => 'FK_B8A2392C6AF12ED9']);
        $relance->addIndex(['emprunt_id'], 'IDX_B8A2392CAE7FEF94');
        $relance->addIndex(['valide_par_id'], 'IDX_B8A2392C6AF12ED9');
    }

    public function down(Schema $schema): void
    {
        $schema->dropTable('relance_brouillon');
        $schema->dropTable('emprunt');
        $schema->dropTable('reservation');
        $schema->dropTable('livre_auteur');
        $schema->dropTable('livre');
        $schema->dropTable('auteur');
        $schema->dropTable('editeur');
        $schema->dropTable('categorie');
        $schema->dropTable('user');
    }
}
