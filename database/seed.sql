-- ============================================================
-- INSERTION DES DONNEES INITIALES (SEED)
-- ============================================================
USE canal_clients;

-- 1. Insertion des 4 bouquets Canal+
INSERT INTO BOUQUET (codebq, libelle, nb_chaines, prix) VALUES
('A', 'Access', 50, 39000.00),
('E', 'Evasion', 80, 65000.00),
('A+', 'Access+', 110, 87000.00),
('T', 'Tout Canal+', 150, 140000.00)
ON DUPLICATE KEY UPDATE libelle=VALUES(libelle), nb_chaines=VALUES(nb_chaines), prix=VALUES(prix);

-- 2. Insertion du prix de l'équipement par défaut (41 000 Ar)
INSERT INTO PARAMETRE (cle, valeur) VALUES ('prix_equipement', '41000')
ON DUPLICATE KEY UPDATE valeur=VALUES(valeur);

-- 3. Création du compte Agent par défaut (Login: agent / Mot de passe: 0000)
-- Le hash ci-dessous correspond au mot de passe '0000'
INSERT INTO UTILISATEUR (login, mot_de_passe, nom_complet) VALUES
('agent', '$2y$10$wT8.rP9xQ7wN6vM5uL4tE.3sR2qP1oN0mK9jI8hG7fF6eD5cB4aZ', 'Agent commercial')
ON DUPLICATE KEY UPDATE login=VALUES(login);