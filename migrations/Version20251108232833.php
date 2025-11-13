<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251108232833 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE avis (id INT AUTO_INCREMENT NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE consultation DROP INDEX IDX_964685A691EF7EAA, ADD UNIQUE INDEX UNIQ_964685A691EF7EAA (rendez_vous_id)');
        $this->addSql('ALTER TABLE consultation DROP patient_id, DROP medecin_id');
        $this->addSql('ALTER TABLE ordonnance ADD contenu LONGTEXT NOT NULL');
        $this->addSql('ALTER TABLE patient DROP age');
        $this->addSql('ALTER TABLE rendez_vous CHANGE patient_id patient_id INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE avis');
        $this->addSql('ALTER TABLE consultation DROP INDEX UNIQ_964685A691EF7EAA, ADD INDEX IDX_964685A691EF7EAA (rendez_vous_id)');
        $this->addSql('ALTER TABLE consultation ADD patient_id INT NOT NULL, ADD medecin_id INT NOT NULL');
        $this->addSql('ALTER TABLE ordonnance DROP contenu');
        $this->addSql('ALTER TABLE patient ADD age INT NOT NULL');
        $this->addSql('ALTER TABLE rendez_vous CHANGE patient_id patient_id INT DEFAULT NULL');
    }
}
