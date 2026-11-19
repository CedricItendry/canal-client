-- ============================================================
-- CREATION DE LA BASE DE DONNEES ET DES TABLES
-- ============================================================
CREATE DATABASE IF NOT EXISTS canal_clients CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE canal_clients;

-- 1. TABLE CLIENT
CREATE TABLE IF NOT EXISTS CLIENT (
    numclient INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    adresse VARCHAR(150) NOT NULL,
    telephone VARCHAR(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. TABLE BOUQUET
CREATE TABLE IF NOT EXISTS BOUQUET (
    codebq VARCHAR(2) PRIMARY KEY,
    libelle VARCHAR(30) NOT NULL,
    nb_chaines INT UNSIGNED NOT NULL,
    prix DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. TABLE INSCRIPTION
CREATE TABLE IF NOT EXISTS INSCRIPTION (
    numclient INT UNSIGNED PRIMARY KEY,
    date_inscription DATE NOT NULL,
    date_reception DATE NULL,
    installe TINYINT(1) NOT NULL DEFAULT 0,
    montant_equipement DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_inscription_client FOREIGN KEY (numclient) 
        REFERENCES CLIENT(numclient) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. TABLE ABONNEMENT
CREATE TABLE IF NOT EXISTS ABONNEMENT (
    numab INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_periodes INT UNSIGNED NOT NULL,
    montant_paye DECIMAL(10,2) NOT NULL,
    date_debut DATE NULL,
    date_fin DATE NULL,
    numclient INT UNSIGNED NOT NULL,
    codebq VARCHAR(2) NOT NULL,
    CONSTRAINT chk_periodes CHECK (nombre_periodes >= 1),
    CONSTRAINT chk_dates CHECK (date_fin >= date_debut OR date_fin IS NULL OR date_debut IS NULL),
    CONSTRAINT fk_abonnement_client FOREIGN KEY (numclient) 
        REFERENCES CLIENT(numclient) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_abonnement_bouquet FOREIGN KEY (codebq) 
        REFERENCES BOUQUET(codebq) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 5. TABLE EQUIPEMENT
CREATE TABLE IF NOT EXISTS EQUIPEMENT (
    numero VARCHAR(20) PRIMARY KEY,
    type_equipement ENUM('carte', 'decodeur', 'kit', 'parabole') NOT NULL,
    numclient INT UNSIGNED NOT NULL,
    CONSTRAINT chk_numero_carte CHECK (
        type_equipement != 'carte' OR numero REGEXP '^[0-9]{14}$'
    ),
    CONSTRAINT fk_equipement_client FOREIGN KEY (numclient) 
        REFERENCES CLIENT(numclient) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 6. TABLE UTILISATEUR
CREATE TABLE IF NOT EXISTS UTILISATEUR (
    id_utilisateur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    nom_complet VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 7. TABLE PARAMETRE
CREATE TABLE IF NOT EXISTS PARAMETRE (
    cle VARCHAR(50) PRIMARY KEY,
    valeur VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;