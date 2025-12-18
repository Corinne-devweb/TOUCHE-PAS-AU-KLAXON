-- ============================================
-- Script de création de la base de données
-- ============================================

-- Suppression de la base si elle existe déjà
DROP DATABASE IF EXISTS covoiturage;

-- Création de la base de données
CREATE DATABASE covoiturage CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Utilisation de la base de données
USE covoiturage;

-- ============================================
-- TABLE: utilisateur
-- ============================================
CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20) NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('utilisateur', 'administrateur') NOT NULL DEFAULT 'utilisateur',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pour améliorer les performances de recherche par email
CREATE INDEX idx_email ON utilisateur(email);
CREATE INDEX idx_role ON utilisateur(role);

-- ============================================
-- TABLE: agence
-- ============================================
CREATE TABLE agence (
    id_agence INT AUTO_INCREMENT PRIMARY KEY,
    nom_ville VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pour améliorer les performances de recherche par ville
CREATE INDEX idx_nom_ville ON agence(nom_ville);

-- ============================================
-- TABLE: trajet
-- ============================================
CREATE TABLE trajet (
    id_trajet INT AUTO_INCREMENT PRIMARY KEY,
    date_heure_depart DATETIME NOT NULL,
    date_heure_arrivee DATETIME NOT NULL,
    nb_places_total INT NOT NULL,
    nb_places_disponibles INT NOT NULL,
    id_utilisateur_auteur INT NOT NULL,
    id_agence_depart INT NOT NULL,
    id_agence_arrivee INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Contraintes de clés étrangères
    CONSTRAINT fk_trajet_utilisateur 
        FOREIGN KEY (id_utilisateur_auteur) 
        REFERENCES utilisateur(id_utilisateur) 
        ON DELETE CASCADE 
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_trajet_agence_depart 
        FOREIGN KEY (id_agence_depart) 
        REFERENCES agence(id_agence) 
        ON DELETE RESTRICT 
        ON UPDATE CASCADE,
    
    CONSTRAINT fk_trajet_agence_arrivee 
        FOREIGN KEY (id_agence_arrivee) 
        REFERENCES agence(id_agence) 
        ON DELETE RESTRICT 
        ON UPDATE CASCADE
        
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Index pour améliorer les performances des requêtes fréquentes
CREATE INDEX idx_date_depart ON trajet(date_heure_depart);
CREATE INDEX idx_places_disponibles ON trajet(nb_places_disponibles);
CREATE INDEX idx_auteur ON trajet(id_utilisateur_auteur);
CREATE INDEX idx_agence_depart ON trajet(id_agence_depart);
CREATE INDEX idx_agence_arrivee ON trajet(id_agence_arrivee);

-- ============================================
-- VUE: trajets_disponibles
-- ============================================
CREATE VIEW trajets_disponibles AS
SELECT 
    t.id_trajet,
    t.date_heure_depart,
    t.date_heure_arrivee,
    t.nb_places_total,
    t.nb_places_disponibles,
    ad.nom_ville AS ville_depart,
    aa.nom_ville AS ville_arrivee,
    u.prenom,
    u.nom,
    u.email,
    u.telephone,
    t.id_utilisateur_auteur
FROM trajet t
INNER JOIN agence ad ON t.id_agence_depart = ad.id_agence
INNER JOIN agence aa ON t.id_agence_arrivee = aa.id_agence
INNER JOIN utilisateur u ON t.id_utilisateur_auteur = u.id_utilisateur
WHERE t.nb_places_disponibles > 0 
  AND t.date_heure_depart > NOW()
ORDER BY t.date_heure_depart ASC;

-- ============================================
-- COMMENTAIRES SUR LES TABLES
-- ============================================
ALTER TABLE utilisateur COMMENT = 'Table des employés de l''entreprise';
ALTER TABLE agence COMMENT = 'Table des agences (villes) de l''entreprise';
ALTER TABLE trajet COMMENT = 'Table des trajets de covoiturage proposés';

