<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261202000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Ajoute le champ nom aux utilisateurs';
    }

    public function up(Schema $schema): void
    {
        $schema->getTable('user')->addColumn('nom', 'string', [
            'length' => 100,
            'notnull' => true,
            'default' => '',
        ]);
    }

    public function down(Schema $schema): void
    {
        $schema->getTable('user')->dropColumn('nom');
    }
}
