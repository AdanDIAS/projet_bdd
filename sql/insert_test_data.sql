-- ============================================
-- Script d'insertion des données de test
-- Projet : Gestion des Absences
-- ============================================

USE gestion_absences;

-- ============================================
-- Insertion des utilisateurs de test
-- ============================================
INSERT INTO utilisateurs (id_utilisateur, role) VALUES
('p12345678', 'eleve'),
('p11111111', 'eleve'),
('p22222222', 'eleve'),
('s00000001', 'secretariat'),
('a00000001', 'admin');

-- ============================================
-- Insertion des absences de test
-- ============================================
INSERT INTO absences (id_utilisateur, date_debut, date_fin, nb_demi_journees, raison, statut, fichier_justificatif, valide_par, date_validation) VALUES
-- Absences de l'élève p12345678
('p12345678', '2025-01-06', '2025-01-08', 5, 'Rendez-vous médical', 'justifiee', 'justificatif_1.pdf', 's00000001', '2025-01-09 10:30:00'),
('p12345678', '2025-01-13', '2025-01-13', 2, 'Problème de transport', 'en_attente', NULL, NULL, NULL),
('p12345678', '2025-01-20', '2025-01-21', 3, 'Maladie', 'refusee', NULL, 's00000001', '2025-01-22 14:00:00'),

-- Absences de l'élève p11111111
('p11111111', '2025-01-07', '2025-01-10', 6, 'Grippe', 'justifiee', 'justificatif_2.pdf', 's00000001', '2025-01-11 09:00:00'),
('p11111111', '2025-01-15', '2025-01-15', 1, 'Rendez-vous administratif', 'en_attente', NULL, NULL, NULL),

-- Absences de l'élève p22222222
('p22222222', '2025-01-02', '2025-01-03', 4, 'Raison familiale', 'justifiee', 'justificatif_3.pdf', 'a00000001', '2025-01-04 11:00:00'),
('p22222222', '2025-01-09', '2025-01-09', 2, 'Absent sans motif', 'refusee', NULL, 's00000001', '2025-01-10 16:30:00');
