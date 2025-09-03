<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250903122618 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // Création de la table messenger
        if (!$schema->hasTable('messenger_messages')) {
            $this->addSql('CREATE TABLE messenger_messages (
        id BIGINT AUTO_INCREMENT NOT NULL,
        body LONGTEXT NOT NULL,
        headers LONGTEXT NOT NULL,
        queue_name VARCHAR(190) NOT NULL,
        created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
        available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\',
        delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\',
        INDEX IDX_75EA56E0FB7336F0 (queue_name),
        INDEX IDX_75EA56E0E3BD61CE (available_at),
        INDEX IDX_75EA56E016BA31DB (delivered_at),
        PRIMARY KEY(id)
    ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        }

        if (!$schema->getTable('comment')->hasColumn('comments_id')) {
            $this->addSql('ALTER TABLE comment ADD comments_id INT DEFAULT NULL');
            $this->addSql('ALTER TABLE comment ADD CONSTRAINT FK_9474526C63379586 FOREIGN KEY (comments_id) REFERENCES wish (id)');
            $this->addSql('CREATE INDEX IDX_9474526C63379586 ON comment (comments_id)');
        }

        // Supprime la contrainte FK de category_id avant modification
        $this->addSql('ALTER TABLE wish DROP FOREIGN KEY FK_D7D174C912469DE2');

        // Modifie les colonnes de wish
        $this->addSql('ALTER TABLE wish DROP date_updated, CHANGE category_id category_id INT NOT NULL, CHANGE title title VARCHAR(250) NOT NULL, CHANGE description description LONGTEXT DEFAULT NULL, CHANGE is_published is_published TINYINT(1) DEFAULT NULL, CHANGE date_created date_created DATETIME DEFAULT NULL');

        // Recrée la contrainte FK
        $this->addSql('ALTER TABLE wish ADD CONSTRAINT FK_D7D174C912469DE2 FOREIGN KEY (category_id) REFERENCES category (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE messenger_messages');
        $this->addSql('ALTER TABLE comment DROP FOREIGN KEY FK_9474526C63379586');
        $this->addSql('DROP INDEX IDX_9474526C63379586 ON comment');
        $this->addSql('ALTER TABLE comment DROP comments_id');
        $this->addSql('ALTER TABLE wish ADD date_updated DATE DEFAULT NULL, CHANGE category_id category_id INT DEFAULT NULL, CHANGE title title VARCHAR(255) NOT NULL, CHANGE description description LONGTEXT NOT NULL, CHANGE is_published is_published TINYINT(1) NOT NULL, CHANGE date_created date_created DATE NOT NULL');
    }
}
