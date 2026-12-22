<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261222224827 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add Address';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE address (first_name VARCHAR(255) NOT NULL, last_name VARCHAR(255) NOT NULL, email VARCHAR(255) NOT NULL, phone_number VARCHAR(255) NOT NULL, street VARCHAR(255) NOT NULL, complement VARCHAR(255) DEFAULT NULL, postal_code VARCHAR(255) NOT NULL, city VARCHAR(255) NOT NULL, country VARCHAR(255) NOT NULL, id UUID NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE cart ADD session_token VARCHAR(255) NOT NULL');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_BA388B7844A19ED ON cart (session_token)');
        $this->addSql('ALTER TABLE "order" ADD billing_address_id UUID NOT NULL');
        $this->addSql('ALTER TABLE "order" ADD shipping_address_id UUID DEFAULT NULL');
        $this->addSql('ALTER TABLE "order" ADD CONSTRAINT FK_F529939879D0C0E4 FOREIGN KEY (billing_address_id) REFERENCES address (id) NOT DEFERRABLE');
        $this->addSql('ALTER TABLE "order" ADD CONSTRAINT FK_F52993984D4CFF2B FOREIGN KEY (shipping_address_id) REFERENCES address (id) NOT DEFERRABLE');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F529939879D0C0E4 ON "order" (billing_address_id)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_F52993984D4CFF2B ON "order" (shipping_address_id)');
        $this->addSql('ALTER INDEX uniq_f42963971ad5chis RENAME TO UNIQ_F5299398AEA34913');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE address');
        $this->addSql('DROP INDEX UNIQ_BA388B7844A19ED');
        $this->addSql('ALTER TABLE cart DROP session_token');
        $this->addSql('ALTER TABLE "order" DROP CONSTRAINT FK_F529939879D0C0E4');
        $this->addSql('ALTER TABLE "order" DROP CONSTRAINT FK_F52993984D4CFF2B');
        $this->addSql('DROP INDEX UNIQ_F529939879D0C0E4');
        $this->addSql('DROP INDEX UNIQ_F52993984D4CFF2B');
        $this->addSql('ALTER TABLE "order" DROP billing_address_id');
        $this->addSql('ALTER TABLE "order" DROP shipping_address_id');
        $this->addSql('ALTER INDEX uniq_f5299398aea34913 RENAME TO uniq_f42963971ad5chis');
    }
}
