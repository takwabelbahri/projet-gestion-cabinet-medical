<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migration corrigée pour MySQL.
 */
final class Version20251108232833 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Création table avis, modification consultation, ordonnance, patient et rendez_vous';
    }

    public function up(Schema $schema): void
    {
        // Création de la table avis
        $this->addSql('CREATE TABLE avis (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // Modification de consultation : supprimer la clé étrangère avant de modifier l’index
        $this->addSql('ALTER TABLE consultation DROP FOREIGN KEY IF EXISTS FK_CONSULTATION_RENDEZ_VOUS'); // Remplace par le nom exact si nécessaire
        $this->addSql('ALTER TABLE consultation DROP INDEX IF EXISTS IDX_964685A691EF7EAA, ADD UNIQUE INDEX UNIQ_964685A691EF7EAA (rendez_vous_id)');

        // Suppression des colonnes patient_id et medecin_id
        $this->addSql('ALTER TABLE consultation DROP COLUMN patient_id, DROP COLUMN medecin_id');

        // Ajout du contenu dans ordonnance
        $this->addSql('ALTER TABLE ordonnance ADD contenu LONGTEXT NOT NULL');

        // Suppression de l’âge dans patient
        $this->addSql('ALTER TABLE patient DROP COLUMN age');

        // Modification patient_id dans rendez_vous pour ne pas autoriser null
        $this->addSql('ALTER TABLE rendez_vous CHANGE patient_id patient_id INT NOT NULL');

        // Recréation éventuelle de la clé étrangère après modification
        $this->addSql('ALTER TABLE consultation ADD CONSTRAINT FK_CONSULTATION_RENDEZ_VOUS FOREIGN KEY (rendez_vous_id) REFERENCES rendez_vous (id)');
    }

    public function down(Schema $schema): void
    {
        // Suppression table avis
        $this->addSql('DROP TABLE avis');

        // Revenir sur l’index de consultation
        $this->addSql('ALTER TABLE consultation DROP INDEX UNIQ_964685A691EF7EAA, ADD INDEX IDX_964685A691EF7EAA (rendez_vous_id)');

        // Ajout des colonnes patient_id et medecin_id
        $this->addSql('ALTER TABLE consultation ADD patient_id INT NOT NULL, ADD medecin_id INT NOT NULL');

        // Suppression contenu dans ordonnance
        $this->addSql('ALTER TABLE ordonnance DROP COLUMN contenu');

        // Ajout age dans patient
        $this->addSql('ALTER TABLE patient ADD age INT NOT NULL');

        // Revenir sur rendez_vous patient_id nullable
        $this->addSql('ALTER TABLE rendez_vous CHANGE patient_id patient_id INT DEFAULT NULL');

        // Recréation de la clé étrangère initiale
        $this->addSql('ALTER TABLE consultation ADD CONSTRAINT FK_CONSULTATION_RENDEZ_VOUS FOREIGN KEY (rendez_vous_id) REFERENCES rendez_vous (id)');
    }
}
