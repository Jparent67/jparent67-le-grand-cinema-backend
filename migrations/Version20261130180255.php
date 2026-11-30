<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261130180255 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Associe les séances aux salles existantes sans perdre les données.';
    }

    public function up(Schema $schema): void
    {
        // 1. Vérifier que toutes les séances possèdent une salle correspondante
        $unmatchedRooms = (int) $this->connection->fetchOne('
            SELECT COUNT(*)
            FROM seance
            LEFT JOIN salle ON salle.name = seance.room
            WHERE salle.id IS NULL
        ');

        $this->abortIf(
            $unmatchedRooms > 0,
            'Certaines séances ne correspondent à aucune salle. Migration interrompue.'
        );

        // 2. Ajouter temporairement la colonne salle_id
        $this->addSql('ALTER TABLE seance ADD salle_id INT DEFAULT NULL');

        // 3. Associer chaque séance à sa salle existante
        $this->addSql('
            UPDATE seance
            INNER JOIN salle ON salle.name = seance.room
            SET seance.salle_id = salle.id
        ');

        // 4. Rendre la relation obligatoire
        $this->addSql('ALTER TABLE seance MODIFY salle_id INT NOT NULL');

        // 5. Ajouter la clé étrangère
        $this->addSql('
            ALTER TABLE seance
            ADD CONSTRAINT FK_DF7DFD0EDC304035
            FOREIGN KEY (salle_id) REFERENCES salle (id)
        ');

        // 6. Ajouter un index sur la relation
        $this->addSql('
            CREATE INDEX IDX_DF7DFD0EDC304035
            ON seance (salle_id)
        ');
    }

    public function down(Schema $schema): void
    {
        // Supprimer la relation en cas de retour arrière
        $this->addSql('
            ALTER TABLE seance
            DROP FOREIGN KEY FK_DF7DFD0EDC304035
        ');

        $this->addSql('
            DROP INDEX IDX_DF7DFD0EDC304035 ON seance
        ');

        $this->addSql('ALTER TABLE seance DROP salle_id');
    }
}
