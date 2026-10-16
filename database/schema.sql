CREATE DATABASE IF NOT EXISTS canal_clients
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE canal_clients;

CREATE TABLE client (
  numclient  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom        VARCHAR(50)  NOT NULL,
  prenom     VARCHAR(50)  NOT NULL,
  adresse    VARCHAR(150) NOT NULL,
  telephone  VARCHAR(15)  NOT NULL
) ENGINE=InnoDB;

CREATE TABLE inscription (
  numclient           INT UNSIGNED PRIMARY KEY,
  date_inscription    DATE NOT NULL,
  date_reception      DATE NULL,
  installe            TINYINT(1) NOT NULL DEFAULT 0,
  montant_equipement  DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_inscription_client
    FOREIGN KEY (numclient) REFERENCES client (numclient)
) ENGINE=InnoDB;

CREATE TABLE bouquet (
  codebq      VARCHAR(2) PRIMARY KEY,
  libelle     VARCHAR(30) NOT NULL,
  nb_chaines  INT UNSIGNED NOT NULL,
  prix        DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE abonnement (
  numab            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre_periodes  INT UNSIGNED NOT NULL,
  montant_paye     DECIMAL(10,2) NOT NULL,
  date_debut       DATE NULL,
  date_fin         DATE NULL,
  numclient        INT UNSIGNED NOT NULL,
  codebq           VARCHAR(2) NOT NULL,
  CONSTRAINT chk_abonnement_periodes CHECK (nombre_periodes >= 1),
  CONSTRAINT chk_abonnement_dates
    CHECK (date_debut IS NULL OR date_fin IS NULL OR date_fin >= date_debut),
  CONSTRAINT fk_abonnement_client
    FOREIGN KEY (numclient) REFERENCES client (numclient),
  CONSTRAINT fk_abonnement_bouquet
    FOREIGN KEY (codebq) REFERENCES bouquet (codebq)
) ENGINE=InnoDB;

CREATE TABLE equipement (
  numero           VARCHAR(20) PRIMARY KEY,
  type_equipement  ENUM('carte', 'decodeur', 'kit', 'parabole') NOT NULL,
  numclient        INT UNSIGNED NOT NULL,
  CONSTRAINT chk_numero_carte
    CHECK (type_equipement <> 'carte' OR numero REGEXP '^[0-9]{14}$'),
  CONSTRAINT fk_equipement_client
    FOREIGN KEY (numclient) REFERENCES client (numclient)
) ENGINE=InnoDB;

CREATE TABLE utilisateur (
  id_utilisateur  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  login           VARCHAR(50)  NOT NULL UNIQUE,
  mot_de_passe    VARCHAR(255) NOT NULL,
  nom_complet     VARCHAR(100) NOT NULL
) ENGINE=InnoDB;