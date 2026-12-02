<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261202044952 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE archivo (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(255) NOT NULL, ruta VARCHAR(255) NOT NULL, tipo VARCHAR(100) NOT NULL, fecha_subida DATETIME NOT NULL, subido_por_id INT NOT NULL, mision_id INT DEFAULT NULL, dron_id INT DEFAULT NULL, INDEX IDX_3529B482446C2E6 (subido_por_id), INDEX IDX_3529B4822F612167 (mision_id), INDEX IDX_3529B482FDE467CC (dron_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE dron (id INT AUTO_INCREMENT NOT NULL, matricula VARCHAR(100) NOT NULL, modelo VARCHAR(150) NOT NULL, estado VARCHAR(50) NOT NULL, capacidad_carga DOUBLE PRECISION NOT NULL, UNIQUE INDEX UNIQ_8A1A384115DF1885 (matricula), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE establecimiento (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, ubicacion VARCHAR(255) NOT NULL, superficie DOUBLE PRECISION NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE insumo (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, tipo VARCHAR(50) NOT NULL, unidad VARCHAR(50) NOT NULL, stock DOUBLE PRECISION NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE log_evento (id INT AUTO_INCREMENT NOT NULL, fecha DATETIME NOT NULL, nivel VARCHAR(20) NOT NULL, mensaje LONGTEXT NOT NULL, usuario_id INT DEFAULT NULL, INDEX IDX_527C58A7DB38439E (usuario_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE mantenimiento (id INT AUTO_INCREMENT NOT NULL, fecha DATETIME NOT NULL, descripcion LONGTEXT NOT NULL, costo DOUBLE PRECISION NOT NULL, dron_id INT NOT NULL, tecnico_id INT NOT NULL, INDEX IDX_3D4013D5FDE467CC (dron_id), INDEX IDX_3D4013D5841DB1E7 (tecnico_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE mision (id INT AUTO_INCREMENT NOT NULL, fecha_planificada DATETIME NOT NULL, estado VARCHAR(50) NOT NULL, observaciones LONGTEXT DEFAULT NULL, parcela_id INT NOT NULL, dron_id INT NOT NULL, piloto_id INT NOT NULL, insumo_id INT NOT NULL, INDEX IDX_E7696CF11491307D (parcela_id), INDEX IDX_E7696CF1FDE467CC (dron_id), INDEX IDX_E7696CF19AAD4A8D (piloto_id), INDEX IDX_E7696CF1CE208F97 (insumo_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE parcela (id INT AUTO_INCREMENT NOT NULL, nombre VARCHAR(150) NOT NULL, superficie DOUBLE PRECISION NOT NULL, cultivo VARCHAR(150) NOT NULL, establecimiento_id INT NOT NULL, INDEX IDX_A5CC444671B61351 (establecimiento_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE user (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, nombre VARCHAR(100) NOT NULL, apellido VARCHAR(100) NOT NULL, activo TINYINT NOT NULL, fecha_creacion DATETIME NOT NULL, UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL (email), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE archivo ADD CONSTRAINT FK_3529B482446C2E6 FOREIGN KEY (subido_por_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE archivo ADD CONSTRAINT FK_3529B4822F612167 FOREIGN KEY (mision_id) REFERENCES mision (id)');
        $this->addSql('ALTER TABLE archivo ADD CONSTRAINT FK_3529B482FDE467CC FOREIGN KEY (dron_id) REFERENCES dron (id)');
        $this->addSql('ALTER TABLE log_evento ADD CONSTRAINT FK_527C58A7DB38439E FOREIGN KEY (usuario_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE mantenimiento ADD CONSTRAINT FK_3D4013D5FDE467CC FOREIGN KEY (dron_id) REFERENCES dron (id)');
        $this->addSql('ALTER TABLE mantenimiento ADD CONSTRAINT FK_3D4013D5841DB1E7 FOREIGN KEY (tecnico_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE mision ADD CONSTRAINT FK_E7696CF11491307D FOREIGN KEY (parcela_id) REFERENCES parcela (id)');
        $this->addSql('ALTER TABLE mision ADD CONSTRAINT FK_E7696CF1FDE467CC FOREIGN KEY (dron_id) REFERENCES dron (id)');
        $this->addSql('ALTER TABLE mision ADD CONSTRAINT FK_E7696CF19AAD4A8D FOREIGN KEY (piloto_id) REFERENCES user (id)');
        $this->addSql('ALTER TABLE mision ADD CONSTRAINT FK_E7696CF1CE208F97 FOREIGN KEY (insumo_id) REFERENCES insumo (id)');
        $this->addSql('ALTER TABLE parcela ADD CONSTRAINT FK_A5CC444671B61351 FOREIGN KEY (establecimiento_id) REFERENCES establecimiento (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE archivo DROP FOREIGN KEY FK_3529B482446C2E6');
        $this->addSql('ALTER TABLE archivo DROP FOREIGN KEY FK_3529B4822F612167');
        $this->addSql('ALTER TABLE archivo DROP FOREIGN KEY FK_3529B482FDE467CC');
        $this->addSql('ALTER TABLE log_evento DROP FOREIGN KEY FK_527C58A7DB38439E');
        $this->addSql('ALTER TABLE mantenimiento DROP FOREIGN KEY FK_3D4013D5FDE467CC');
        $this->addSql('ALTER TABLE mantenimiento DROP FOREIGN KEY FK_3D4013D5841DB1E7');
        $this->addSql('ALTER TABLE mision DROP FOREIGN KEY FK_E7696CF11491307D');
        $this->addSql('ALTER TABLE mision DROP FOREIGN KEY FK_E7696CF1FDE467CC');
        $this->addSql('ALTER TABLE mision DROP FOREIGN KEY FK_E7696CF19AAD4A8D');
        $this->addSql('ALTER TABLE mision DROP FOREIGN KEY FK_E7696CF1CE208F97');
        $this->addSql('ALTER TABLE parcela DROP FOREIGN KEY FK_A5CC444671B61351');
        $this->addSql('DROP TABLE archivo');
        $this->addSql('DROP TABLE dron');
        $this->addSql('DROP TABLE establecimiento');
        $this->addSql('DROP TABLE insumo');
        $this->addSql('DROP TABLE log_evento');
        $this->addSql('DROP TABLE mantenimiento');
        $this->addSql('DROP TABLE mision');
        $this->addSql('DROP TABLE parcela');
        $this->addSql('DROP TABLE user');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
