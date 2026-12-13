<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261213135809 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE academic_research (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, document VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE photo_journalism (id INT AUTO_INCREMENT NOT NULL, illustration VARCHAR(255) NOT NULL, theme_photo_id INT NOT NULL, INDEX IDX_E2FDBD57DCA05EFB (theme_photo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE theme_photo (id INT AUTO_INCREMENT NOT NULL, title VARCHAR(255) NOT NULL, cover VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE video_content (id INT AUTO_INCREMENT NOT NULL, description VARCHAR(255) DEFAULT NULL, iframe VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE photo_journalism ADD CONSTRAINT FK_E2FDBD57DCA05EFB FOREIGN KEY (theme_photo_id) REFERENCES theme_photo (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE photo_journalism DROP FOREIGN KEY FK_E2FDBD57DCA05EFB');
        $this->addSql('DROP TABLE academic_research');
        $this->addSql('DROP TABLE photo_journalism');
        $this->addSql('DROP TABLE theme_photo');
        $this->addSql('DROP TABLE video_content');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
