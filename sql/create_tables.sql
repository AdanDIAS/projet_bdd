-- ============================================
-- Script de création de la base de données
-- Projet : Gestion des Absences
-- ============================================

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS gestion_absences 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_general_ci;

USE gestion_absences;

-- ============================================
-- Table : utilisateurs
-- Stocke les utilisateurs et leurs rôles
-- ============================================
CREATE TABLE IF NOT EXISTS utilisateurs (
    id_utilisateur VARCHAR(20) PRIMARY KEY,
    role ENUM('eleve', 'secretariat', 'admin') NOT NULL DEFAULT 'eleve',
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================
-- Table : absences
-- Stocke les déclarations d'absence
-- ============================================
CREATE TABLE IF NOT EXISTS absences (
    id_absence INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur VARCHAR(20) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    nb_demi_journees INT NOT NULL,
    raison TEXT NOT NULL,
    statut ENUM('en_attente', 'justifiee', 'refusee') NOT NULL DEFAULT 'en_attente',
    fichier_justificatif VARCHAR(255) DEFAULT NULL,
    date_declaration DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    valide_par VARCHAR(20) DEFAULT NULL,
    date_validation DATETIME DEFAULT NULL,
    
    -- Clés étrangères
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur) ON DELETE CASCADE,
    FOREIGN KEY (valide_par) REFERENCES utilisateurs(id_utilisateur) ON DELETE SET NULL,
    
    -- Index pour les recherches fréquentes
    INDEX idx_utilisateur (id_utilisateur),
    INDEX idx_statut (statut),
    INDEX idx_dates (date_debut, date_fin)
) ENGINE=InnoDB;
