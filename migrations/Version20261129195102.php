<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261129195102 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Convert film and seance tables to InnoDB and add the foreign key between them.';
    }

    public function up(Schema $schema): void
    {
        // Convertir les deux tables en InnoDB.
        $this->addSql('ALTER TABLE film ENGINE = InnoDB');
        $this->addSql('ALTER TABLE seance ENGINE = InnoDB');

        // Ajouter la clé étrangère entre seance et film.
        $this->addSql(
            'ALTER TABLE seance
            ADD CONSTRAINT FK_DF7DFD0E567F5183
            FOREIGN KEY (film_id) REFERENCES film (id)'
        );
    }

    public function down(Schema $schema): void
    {
        // Supprimer la clé étrangère.
        $this->addSql(
            'ALTER TABLE seance
            DROP FOREIGN KEY FK_DF7DFD0E567F5183'
        );

        // Les tables restent en InnoDB pour conserver
        // un moteur compatible avec les relations.
    }
}
