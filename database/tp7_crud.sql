-- ============================================================
--  TP 7 — Base de données tp7_crud
--  Centre de formation : formations / etudiants / modules
-- ============================================================

CREATE DATABASE IF NOT EXISTS tp7_crud
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE tp7_crud;

DROP TABLE IF EXISTS etudiants;
DROP TABLE IF EXISTS modules;
DROP TABLE IF EXISTS formations;

-- Entité 1 : formations (1 formation -- N étudiants, 1 formation -- N modules)
CREATE TABLE formations (
    id_formation INT AUTO_INCREMENT PRIMARY KEY,
    intitule     VARCHAR(120)  NOT NULL,
    niveau       VARCHAR(60)   NOT NULL,
    duree_mois   INT           NOT NULL,
    frais        DECIMAL(10,2) NOT NULL
) ENGINE=InnoDB;

-- Entité 2 : etudiants (clé étrangère vers formations)
CREATE TABLE etudiants (
    id_etudiant  INT AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(60)  NOT NULL,
    prenom       VARCHAR(60)  NOT NULL,
    email        VARCHAR(150) NOT NULL UNIQUE,
    id_formation INT          NOT NULL,
    CONSTRAINT fk_etudiant_formation
        FOREIGN KEY (id_formation) REFERENCES formations (id_formation)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Entité 3 : modules (clé étrangère vers formations)
CREATE TABLE modules (
    id_module     INT AUTO_INCREMENT PRIMARY KEY,
    libelle       VARCHAR(120) NOT NULL,
    volume_heures INT          NOT NULL,
    id_formation  INT          NOT NULL,
    CONSTRAINT fk_module_formation
        FOREIGN KEY (id_formation) REFERENCES formations (id_formation)
        ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------- Données de test -------------------------
INSERT INTO formations (intitule, niveau, duree_mois, frais) VALUES
('Développement Web Full Stack', 'Licence 3', 12, 18000.00),
('Data Science & IA',            'Master 1',  18, 24000.00),
('Cybersécurité & Réseaux',      'Licence 2',  9, 15000.00);

INSERT INTO etudiants (nom, prenom, email, id_formation) VALUES
('Bennani', 'Sara',   'sara.bennani@centre.ma',   1),
('El Amrani', 'Youssef', 'youssef.elamrani@centre.ma', 1),
('Ouazzani', 'Nada',  'nada.ouazzani@centre.ma',  2),
('Tazi', 'Mehdi',     'mehdi.tazi@centre.ma',     2),
('Fassi', 'Imane',    'imane.fassi@centre.ma',     3),
('Chraibi', 'Omar',   'omar.chraibi@centre.ma',    1),
('Idrissi', 'Salma',  'salma.idrissi@centre.ma',   3);

INSERT INTO modules (libelle, volume_heures, id_formation) VALUES
('HTML5 & CSS3',                40, 1),
('JavaScript & DOM',            60, 1),
('PHP & MySQL avec PDO',        70, 1),
('Python pour la Data',         80, 2),
('Machine Learning',            90, 2),
('Fondamentaux des réseaux',    50, 3);
