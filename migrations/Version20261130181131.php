<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261130181131 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Supprime l’ancien champ room après migration vers la relation Salle.';
    }

    public function up(Schema $schema): void
    {
        // Supprimer l'ancien champ texte room
        $this->addSql('ALTER TABLE seance DROP room');
    }

    public function down(Schema $schema): void
    {
        // 1. Recréer temporairement la colonne room
        $this->addSql('ALTER TABLE seance ADD room VARCHAR(255) DEFAULT NULL');

        // 2. Récupérer le nom de la salle depuis la relation existante
        $this->addSql('
            UPDATE seance
            INNER JOIN salle ON salle.id = seance.salle_id
            SET seance.room = salle.name
        ');

        // 3. Rendre la colonne obligatoire
        $this->addSql('ALTER TABLE seance MODIFY room VARCHAR(255) NOT NULL');
    }
}
