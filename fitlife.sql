-- Création de la base de données
CREATE DATABASE IF NOT EXISTS fitlife;
USE fitlife;

-- Table membre
CREATE TABLE IF NOT EXISTS membre (
    Id_Membre INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    sexe VARCHAR(10)
) ENGINE=InnoDB;

-- Table cours
CREATE TABLE IF NOT EXISTS cours (
    Id_Cours INT AUTO_INCREMENT PRIMARY KEY,
    libelle VARCHAR(100) NOT NULL,
    type VARCHAR(50),
    duree_minutes INT,
    horaire TIME,
    capacite INT DEFAULT 20
) ENGINE=InnoDB;

-- Table inscription
CREATE TABLE IF NOT EXISTS inscription (
    Id_Inscription INT AUTO_INCREMENT PRIMARY KEY,
    Id_Membre INT NOT NULL,
    Id_Cours INT NOT NULL,
    date_inscription DATE NOT NULL,
    statut VARCHAR(20),
    FOREIGN KEY (Id_Membre) REFERENCES membre(Id_Membre) ON DELETE CASCADE,
    FOREIGN KEY (Id_Cours) REFERENCES cours(Id_Cours) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Table abonnement
CREATE TABLE IF NOT EXISTS abonnement (
    Id_Abonnement INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(50) NOT NULL,
    prix DECIMAL(10, 2) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    Id_Membre INT NOT NULL,
    FOREIGN KEY (Id_Membre) REFERENCES membre(Id_Membre) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Données de test
INSERT INTO membre (nom, prenom, email, sexe) VALUES
('Dupont', 'Jean', 'jean.dupont@email.com', 'H'),
('Martin', 'Alice', 'alice.martin@email.com', 'F'),
('Durand', 'Marc', 'marc.durand@email.com', 'H');

INSERT INTO cours (libelle, type, duree_minutes, horaire, capacite) VALUES
('Yoga Débutant', 'Bien-être', 60, '09:00:00', 2),
('Crossfit Intense', 'Cardio', 45, '18:30:00', 15);

INSERT INTO inscription (Id_Membre, Id_Cours, date_inscription, statut) VALUES
(1, 1, '2023-10-01', 'Confirmé'),
(2, 2, '2023-10-05', 'En attente');

INSERT INTO abonnement (type, prix, date_debut, date_fin, Id_Membre) VALUES
('Annuel', 350.00, '2023-01-01', '2023-12-31', 1),
('Mensuel', 40.00, '2023-10-01', '2023-10-31', 2);
