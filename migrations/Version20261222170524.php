<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261222170524 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE bac_culture (id INT AUTO_INCREMENT NOT NULL, identifiant VARCHAR(255) NOT NULL, variete_plante VARCHAR(255) NOT NULL, stade_croissance VARCHAR(255) NOT NULL, date_semis DATE NOT NULL, bassin_id INT NOT NULL, INDEX IDX_9F37EEC5E30215E (bassin_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE bassin (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, espece_poisson VARCHAR(255) NOT NULL, nombre INT NOT NULL, poids_moyen DOUBLE PRECISION NOT NULL, volume_eau DOUBLE PRECISION NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE releve_qualite (id INT AUTO_INCREMENT NOT NULL, ph DOUBLE PRECISION NOT NULL, nitrates_mg_l DOUBLE PRECISION NOT NULL, nitrites_mg_l DOUBLE PRECISION NOT NULL, temperature DOUBLE PRECISION NOT NULL, date DATETIME NOT NULL, bassin_id INT NOT NULL, INDEX IDX_51C724EEE30215E (bassin_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tache (id INT AUTO_INCREMENT NOT NULL, titre VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, date_prevue DATETIME NOT NULL, statut VARCHAR(50) NOT NULL, bassin_id INT NOT NULL, INDEX IDX_93872075E30215E (bassin_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE bac_culture ADD CONSTRAINT FK_9F37EEC5E30215E FOREIGN KEY (bassin_id) REFERENCES bassin (id)');
        $this->addSql('ALTER TABLE releve_qualite ADD CONSTRAINT FK_51C724EEE30215E FOREIGN KEY (bassin_id) REFERENCES bassin (id)');
        $this->addSql('ALTER TABLE tache ADD CONSTRAINT FK_93872075E30215E FOREIGN KEY (bassin_id) REFERENCES bassin (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE bac_culture DROP FOREIGN KEY FK_9F37EEC5E30215E');
        $this->addSql('ALTER TABLE releve_qualite DROP FOREIGN KEY FK_51C724EEE30215E');
        $this->addSql('ALTER TABLE tache DROP FOREIGN KEY FK_93872075E30215E');
        $this->addSql('DROP TABLE bac_culture');
        $this->addSql('DROP TABLE bassin');
        $this->addSql('DROP TABLE releve_qualite');
        $this->addSql('DROP TABLE tache');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
