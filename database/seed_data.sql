-- ============================================
-- Script d'alimentation de la base de données
-- ============================================

USE covoiturage;

-- ============================================
-- INSERTION DES AGENCES
-- ============================================
INSERT INTO agence (nom_ville) VALUES
('Paris'),
('Lyon'),
('Marseille'),
('Toulouse'),
('Nice'),
('Nantes'),
('Strasbourg'),
('Montpellier'),
('Bordeaux'),
('Lille'),
('Rennes'),
('Reims');

-- ============================================
-- INSERTION DES UTILISATEURS
-- ============================================
-- Mot de passe par défaut pour tous : "password123"


-- Premier utilisateur = Administrateur
INSERT INTO utilisateur (nom, prenom, email, telephone, mot_de_passe, role) VALUES
('Martin', 'Alexandre', 'alexandre.martin@email.fr', '0612345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur');

-- Autres utilisateurs = Utilisateurs normaux
INSERT INTO utilisateur (nom, prenom, email, telephone, mot_de_passe, role) VALUES
('Dubois', 'Sophie', 'sophie.dubois@email.fr', '0698765432', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Bernard', 'Julien', 'julien.bernard@email.fr', '0622446688', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Moreau', 'Camille', 'camille.moreau@email.fr', '0611223344', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Lefèvre', 'Lucie', 'lucie.lefevre@email.fr', '0777889900', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Leroy', 'Thomas', 'thomas.leroy@email.fr', '0655443322', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Roux', 'Chloé', 'chloe.roux@email.fr', '0633221199', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Petit', 'Maxime', 'maxime.petit@email.fr', '0766778899', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Garnier', 'Laura', 'laura.garnier@email.fr', '0688776655', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Dupuis', 'Antoine', 'antoine.dupuis@email.fr', '0744556677', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Lefebvre', 'Emma', 'emma.lefebvre@email.fr', '0699887766', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Fontaine', 'Louis', 'louis.fontaine@email.fr', '0655667788', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Chevalier', 'Clara', 'clara.chevalier@email.fr', '0788990011', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Robin', 'Nicolas', 'nicolas.robin@email.fr', '0644332211', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Gauthier', 'Marine', 'marine.gauthier@email.fr', '0677889922', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Fournier', 'Pierre', 'pierre.fournier@email.fr', '0722334455', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Girard', 'Sarah', 'sarah.girard@email.fr', '0688665544', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Lambert', 'Hugo', 'hugo.lambert@email.fr', '0611223366', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Masson', 'Julie', 'julie.masson@email.fr', '0733445566', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur'),
('Henry', 'Arthur', 'arthur.henry@email.fr', '0666554433', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur');

-- ============================================
-- INSERTION DES TRAJETS DE TEST
-- ============================================

-- Trajet 1: Paris -> Lyon
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 1 DAY) + INTERVAL 8 HOUR, DATE_ADD(CURDATE(), INTERVAL 1 DAY) + INTERVAL 13 HOUR, 4, 3, 2, 1, 2);

-- Trajet 2: Lyon -> Marseille
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 2 DAY) + INTERVAL 9 HOUR, DATE_ADD(CURDATE(), INTERVAL 2 DAY) + INTERVAL 12 HOUR, 3, 2, 3, 2, 3);

-- Trajet 3: Marseille -> Nice
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 3 DAY) + INTERVAL 14 HOUR, DATE_ADD(CURDATE(), INTERVAL 3 DAY) + INTERVAL 16 HOUR + INTERVAL 30 MINUTE, 4, 4, 4, 3, 5);

-- Trajet 4: Paris -> Toulouse
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 4 DAY) + INTERVAL 7 HOUR, DATE_ADD(CURDATE(), INTERVAL 4 DAY) + INTERVAL 14 HOUR, 5, 1, 5, 1, 4);

-- Trajet 5: Toulouse -> Bordeaux
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 5 DAY) + INTERVAL 10 HOUR, DATE_ADD(CURDATE(), INTERVAL 5 DAY) + INTERVAL 13 HOUR, 4, 2, 6, 4, 9);

-- Trajet 6: Bordeaux -> Nantes
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 6 DAY) + INTERVAL 8 HOUR + INTERVAL 30 MINUTE, DATE_ADD(CURDATE(), INTERVAL 6 DAY) + INTERVAL 12 HOUR + INTERVAL 30 MINUTE, 3, 3, 7, 9, 6);

-- Trajet 7: Paris -> Strasbourg
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 7 DAY) + INTERVAL 6 HOUR, DATE_ADD(CURDATE(), INTERVAL 7 DAY) + INTERVAL 11 HOUR, 4, 1, 8, 1, 7);

-- Trajet 8: Lille -> Paris
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 8 DAY) + INTERVAL 15 HOUR, DATE_ADD(CURDATE(), INTERVAL 8 DAY) + INTERVAL 18 HOUR, 5, 4, 9, 10, 1);

-- Trajet 9: Rennes -> Nantes
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 9 DAY) + INTERVAL 9 HOUR, DATE_ADD(CURDATE(), INTERVAL 9 DAY) + INTERVAL 10 HOUR + INTERVAL 30 MINUTE, 3, 2, 10, 11, 6);

-- Trajet 10: Nice -> Marseille
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 10 DAY) + INTERVAL 16 HOUR, DATE_ADD(CURDATE(), INTERVAL 10 DAY) + INTERVAL 18 HOUR + INTERVAL 30 MINUTE, 4, 3, 11, 5, 3);

-- Trajet 11: Lyon -> Paris
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 11 DAY) + INTERVAL 7 HOUR + INTERVAL 30 MINUTE, DATE_ADD(CURDATE(), INTERVAL 11 DAY) + INTERVAL 12 HOUR + INTERVAL 30 MINUTE, 5, 5, 12, 2, 1);

-- Trajet 12: Montpellier -> Toulouse
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 12 DAY) + INTERVAL 13 HOUR, DATE_ADD(CURDATE(), INTERVAL 12 DAY) + INTERVAL 16 HOUR, 3, 2, 13, 8, 4);

-- Trajet 13: Strasbourg -> Reims
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 13 DAY) + INTERVAL 11 HOUR, DATE_ADD(CURDATE(), INTERVAL 13 DAY) + INTERVAL 14 HOUR, 4, 3, 14, 7, 12);

-- Trajet 14: Paris -> Lille
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 14 DAY) + INTERVAL 8 HOUR, DATE_ADD(CURDATE(), INTERVAL 14 DAY) + INTERVAL 11 HOUR, 3, 0, 15, 1, 10);

-- Trajet 15: Nantes -> Rennes
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_ADD(CURDATE(), INTERVAL 15 DAY) + INTERVAL 17 HOUR, DATE_ADD(CURDATE(), INTERVAL 15 DAY) + INTERVAL 18 HOUR + INTERVAL 30 MINUTE, 4, 2, 16, 6, 11);

-- Trajets passés (ne doivent pas apparaître sur la page d'accueil)
INSERT INTO trajet (date_heure_depart, date_heure_arrivee, nb_places_total, nb_places_disponibles, id_utilisateur_auteur, id_agence_depart, id_agence_arrivee) VALUES
(DATE_SUB(CURDATE(), INTERVAL 2 DAY) + INTERVAL 8 HOUR, DATE_SUB(CURDATE(), INTERVAL 2 DAY) + INTERVAL 13 HOUR, 4, 2, 17, 1, 2),
(DATE_SUB(CURDATE(), INTERVAL 5 DAY) + INTERVAL 14 HOUR, DATE_SUB(CURDATE(), INTERVAL 5 DAY) + INTERVAL 17 HOUR, 3, 1, 18, 2, 3),
(DATE_SUB(CURDATE(), INTERVAL 10 DAY) + INTERVAL 9 HOUR, DATE_SUB(CURDATE(), INTERVAL 10 DAY) + INTERVAL 12 HOUR, 5, 0, 19, 4, 9);

-- ============================================
-- VÉRIFICATIONS
-- ============================================

-- Afficher le nombre d'enregistrements insérés
SELECT 'UTILISATEURS' AS Table_name, COUNT(*) AS Nombre FROM utilisateur
UNION ALL
SELECT 'AGENCES', COUNT(*) FROM agence
UNION ALL
SELECT 'TRAJETS', COUNT(*) FROM trajet
UNION ALL
SELECT 'TRAJETS DISPONIBLES (futurs)', COUNT(*) FROM trajets_disponibles;

