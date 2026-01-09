<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251228232019 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE administrator (id INT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE demande_stage (id INT AUTO_INCREMENT NOT NULL, etudiant_id INT NOT NULL, stage_id INT NOT NULL, statut VARCHAR(50) NOT NULL, date_demande DATETIME NOT NULL, INDEX IDX_34A21040DDEAB1A3 (etudiant_id), INDEX IDX_34A210402298D193 (stage_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE department (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE document (id INT AUTO_INCREMENT NOT NULL, stage_id INT NOT NULL, nom_fichier VARCHAR(255) NOT NULL, type VARCHAR(50) NOT NULL, date_upload DATETIME NOT NULL, INDEX IDX_D8698A762298D193 (stage_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE encadrant (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, specialite VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE stage (id INT AUTO_INCREMENT NOT NULL, departement_id INT NOT NULL, encadrant_id INT DEFAULT NULL, titre VARCHAR(255) NOT NULL, type VARCHAR(100) NOT NULL, description LONGTEXT NOT NULL, duree INT NOT NULL, statut VARCHAR(50) NOT NULL, INDEX IDX_C27C9369CCF9E01E (departement_id), INDEX IDX_C27C9369FEF1BA4 (encadrant_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE student (id INT NOT NULL, specialite VARCHAR(255) NOT NULL, telephone VARCHAR(20) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', password VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, prenom VARCHAR(255) NOT NULL, discriminator VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_8D93D649E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE administrator ADD CONSTRAINT FK_58DF0651BF396750 FOREIGN KEY (id) REFERENCES user (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE demande_stage ADD CONSTRAINT FK_34A21040DDEAB1A3 FOREIGN KEY (etudiant_id) REFERENCES student (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE demande_stage ADD CONSTRAINT FK_34A210402298D193 FOREIGN KEY (stage_id) REFERENCES stage (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE document ADD CONSTRAINT FK_D8698A762298D193 FOREIGN KEY (stage_id) REFERENCES stage (id)');
        $this->addSql('ALTER TABLE stage ADD CONSTRAINT FK_C27C9369CCF9E01E FOREIGN KEY (departement_id) REFERENCES department (id)');
        $this->addSql('ALTER TABLE stage ADD CONSTRAINT FK_C27C9369FEF1BA4 FOREIGN KEY (encadrant_id) REFERENCES encadrant (id)');
        $this->addSql('ALTER TABLE student ADD CONSTRAINT FK_B723AF33BF396750 FOREIGN KEY (id) REFERENCES user (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE administrator DROP FOREIGN KEY FK_58DF0651BF396750');
        $this->addSql('ALTER TABLE demande_stage DROP FOREIGN KEY FK_34A21040DDEAB1A3');
        $this->addSql('ALTER TABLE demande_stage DROP FOREIGN KEY FK_34A210402298D193');
        $this->addSql('ALTER TABLE document DROP FOREIGN KEY FK_D8698A762298D193');
        $this->addSql('ALTER TABLE stage DROP FOREIGN KEY FK_C27C9369CCF9E01E');
        $this->addSql('ALTER TABLE stage DROP FOREIGN KEY FK_C27C9369FEF1BA4');
        $this->addSql('ALTER TABLE student DROP FOREIGN KEY FK_B723AF33BF396750');
        $this->addSql('DROP TABLE administrator');
        $this->addSql('DROP TABLE demande_stage');
        $this->addSql('DROP TABLE department');
        $this->addSql('DROP TABLE document');
        $this->addSql('DROP TABLE encadrant');
        $this->addSql('DROP TABLE stage');
        $this->addSql('DROP TABLE student');
        $this->addSql('DROP TABLE user');
    }
}
