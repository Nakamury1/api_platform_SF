<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251122151251 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE media (id INT AUTO_INCREMENT NOT NULL, file_path VARCHAR(255) NOT NULL, imagebook_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_6A2CA10C408C0ACA (imagebook_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE media ADD CONSTRAINT FK_6A2CA10C408C0ACA FOREIGN KEY (imagebook_id) REFERENCES book (id)');
        $this->addSql('ALTER TABLE book DROP image');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE media DROP FOREIGN KEY FK_6A2CA10C408C0ACA');
        $this->addSql('DROP TABLE media');
        $this->addSql('ALTER TABLE book ADD image VARCHAR(255) NOT NULL');
    }
}
