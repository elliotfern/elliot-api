<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260304124402 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE 08_aux_biblioteca_moviments (id INT AUTO_INCREMENT NOT NULL, moviment_ca VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE aux_persones_genere (id INT AUTO_INCREMENT NOT NULL, genereCa VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE db_cities (id INT AUTO_INCREMENT NOT NULL, city VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE db_geo_paisos (id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid_binary)\', pais_en VARCHAR(255) NOT NULL, pais_ca VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE db_img (id INT AUTO_INCREMENT NOT NULL, nameImg VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE db_persones (id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid_binary)\', nom VARCHAR(255) NOT NULL, cognoms VARCHAR(255) DEFAULT NULL, slug VARCHAR(255) NOT NULL, sexe_id SMALLINT DEFAULT NULL, any_naixement SMALLINT DEFAULT NULL, mes_naixement SMALLINT DEFAULT NULL, dia_naixement SMALLINT DEFAULT NULL, any_defuncio SMALLINT DEFAULT NULL, mes_defuncio SMALLINT DEFAULT NULL, dia_defuncio SMALLINT DEFAULT NULL, pais_autor_id SMALLINT DEFAULT NULL, img_id SMALLINT DEFAULT NULL, ciutat_naixement_id SMALLINT DEFAULT NULL, ciutat_defuncio_id SMALLINT DEFAULT NULL, web VARCHAR(255) DEFAULT NULL, descripcio LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_8EBF74A0989D9B62 (slug), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE db_persones_grups_relacions (persona_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid_binary)\', grup_id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid_binary)\', INDEX IDX_1782814BF5F88DB9 (persona_id), INDEX IDX_1782814B569AD2DE (grup_id), PRIMARY KEY(persona_id, grup_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE db_persones_grups (id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid_binary)\', grup_ca VARCHAR(255) NOT NULL, grup_es VARCHAR(255) DEFAULT NULL, grup_en VARCHAR(255) DEFAULT NULL, grup_it VARCHAR(255) DEFAULT NULL, grup_fr VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE db_users (id BINARY(16) NOT NULL COMMENT \'(DC2Type:uuid_binary)\', email VARCHAR(255) NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(255) NOT NULL, cognom VARCHAR(255) NOT NULL, userType INT NOT NULL, avatar INT DEFAULT NULL, dateCreated DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_2D3C432E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', available_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', delivered_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE db_persones_grups_relacions ADD CONSTRAINT FK_1782814BF5F88DB9 FOREIGN KEY (persona_id) REFERENCES db_persones (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE db_persones_grups_relacions ADD CONSTRAINT FK_1782814B569AD2DE FOREIGN KEY (grup_id) REFERENCES db_persones_grups (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE db_persones_grups_relacions DROP FOREIGN KEY FK_1782814BF5F88DB9');
        $this->addSql('ALTER TABLE db_persones_grups_relacions DROP FOREIGN KEY FK_1782814B569AD2DE');
        $this->addSql('DROP TABLE 08_aux_biblioteca_moviments');
        $this->addSql('DROP TABLE aux_persones_genere');
        $this->addSql('DROP TABLE db_cities');
        $this->addSql('DROP TABLE db_geo_paisos');
        $this->addSql('DROP TABLE db_img');
        $this->addSql('DROP TABLE db_persones');
        $this->addSql('DROP TABLE db_persones_grups_relacions');
        $this->addSql('DROP TABLE db_persones_grups');
        $this->addSql('DROP TABLE db_users');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
