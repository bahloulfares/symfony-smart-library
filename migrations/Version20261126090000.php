<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261126090000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create library entities: categorie, editeur, auteur, livre, reservation, emprunt, relance_brouillon';
    }

    public function up(Schema $schema): void
    {
        // Table categorie
        $categorie = $schema->createTable('categorie');
        $categorie->addColumn('id', 'integer', ['autoIncrement' => true]);
        $categorie->setPrimaryKey(['id']);
        $categorie->addColumn('nom', 'string', ['length' => 100]);
        $categorie->addColumn('description', 'string', ['length' => 255]);
        $categorie->addUniqueIndex(['nom'], 'UNQ_CATEGORIE_NOM');

        // Table editeur
        $editeur = $schema->createTable('editeur');
        $editeur->addColumn('id', 'integer', ['autoIncrement' => true]);
        $editeur->setPrimaryKey(['id']);
        $editeur->addColumn('nom', 'string', ['length' => 100]);
        $editeur->addColumn('adresse', 'string', ['length' => 255, 'notnull' => false]);
        $editeur->addColumn('ville', 'string', ['length' => 255, 'notnull' => false]);
        $editeur->addColumn('code_postale', 'string', ['length' => 20, 'notnull' => false]);
        $editeur->addColumn('pays', 'string', ['length' => 30, 'notnull' => false]);

        // Table auteur
        $auteur = $schema->createTable('auteur');
        $auteur->addColumn('id', 'integer', ['autoIncrement' => true]);
        $auteur->setPrimaryKey(['id']);
        $auteur->addColumn('nom', 'string', ['length' => 100]);
        $auteur->addColumn('prenom', 'string', ['length' => 100]);
        $auteur->addColumn('biographie', 'text', ['notnull' => false]);

        // Table livre
        $livre = $schema->createTable('livre');
        $livre->addColumn('id', 'integer', ['autoIncrement' => true]);
        $livre->setPrimaryKey(['id']);
        $livre->addColumn('titre', 'string', ['length' => 200]);
        $livre->addColumn('isbn', 'string', ['length' => 13]);
        $livre->addUniqueIndex(['isbn'], 'UNQ_LIVRE_ISBN');
        $livre->addColumn('annee_publication', 'integer');
        $livre->addColumn('resume', 'text', ['notnull' => false]);
        $livre->addColumn('quantite', 'integer');

        $livre->addColumn('categorie_id', 'integer');
        $livre->addColumn('editeur_id', 'integer');

        // Table liaison livre-auteur ( Many-to-Many )
        $livreAuteur = $schema->createTable('livre_auteur');
        $livreAuteur->addColumn('livre_id', 'integer');
        $livreAuteur->addColumn('auteur_id', 'integer');
        $livreAuteur->setPrimaryKey(['livre_id', 'auteur_id']);

        // Table reservation
        $reservation = $schema->createTable('reservation');
        $reservation->addColumn('id', 'integer', ['autoIncrement' => true]);
        $reservation->setPrimaryKey(['id']);
        $reservation->addColumn('statut', 'string', ['length' => 20]);
        $reservation->addColumn('cree_le', 'datetime');
        $reservation->addColumn('expire_le', 'datetime');
        $reservation->addColumn('livre_id', 'integer');
        $reservation->addColumn('etudiant_id', 'integer');

        // Table emprunt
        $emprunt = $schema->createTable('emprunt');
        $emprunt->addColumn('id', 'integer', ['autoIncrement' => true]);
        $emprunt->setPrimaryKey(['id']);
        $emprunt->addColumn('date_emprunt', 'datetime');
        $emprunt->addColumn('date_retour_prevue', 'datetime');
        $emprunt->addColumn('date_retour', 'datetime', ['notnull' => false]);
        $emprunt->addColumn('statut', 'string', ['length' => 20]);
        $emprunt->addColumn('livre_id', 'integer');
        $emprunt->addColumn('etudiant_id', 'integer');
        $emprunt->addColumn('reservation_id', 'integer', ['notnull' => false]);

        // Table relance_brouillon
        $relanceBrouillon = $schema->createTable('relance_brouillon');
        $relanceBrouillon->addColumn('id', 'integer', ['autoIncrement' => true]);
        $relanceBrouillon->setPrimaryKey(['id']);
        $relanceBrouillon->addColumn('emprunt_id', 'integer');
        $relanceBrouillon->addColumn('objet', 'string', ['length' => 255]);
        $relanceBrouillon->addColumn('corps', 'text');
        $relanceBrouillon->addColumn('statut', 'string', ['length' => 20]);
        $relanceBrouillon->addColumn('cree_le', 'datetime');
        $relanceBrouillon->addColumn('valide_le', 'datetime', ['notnull' => false]);
        $relanceBrouillon->addColumn('valide_par_id', 'integer');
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
    }
}