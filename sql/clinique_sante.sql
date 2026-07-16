-- ============================================================
-- Base de données : Clinique Santé - Système de Gestion
-- PFE - Gestion de Clinique en PHP PDO
-- ============================================================

CREATE DATABASE IF NOT EXISTS clinique_sante CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE clinique_sante;

-- Force l'encodage UTF-8 de la connexion d'import (évite le double-encodage des accents)
SET NAMES utf8mb4;

-- ============================================================
-- Table: users (compte de connexion commun aux 3 rôles)
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'medecin', 'patient') NOT NULL DEFAULT 'patient',
    photo VARCHAR(255) DEFAULT NULL,
    statut ENUM('actif', 'inactif') NOT NULL DEFAULT 'actif',
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_token_expire DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Table: specialites
-- ============================================================
CREATE TABLE specialites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    icone VARCHAR(100) DEFAULT NULL,
    description VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

-- ============================================================
-- Table: medecins
-- ============================================================
CREATE TABLE medecins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    specialite_id INT DEFAULT NULL,
    num_ordre VARCHAR(50) DEFAULT NULL,
    description TEXT,
    horaire_debut TIME DEFAULT '09:00:00',
    horaire_fin TIME DEFAULT '17:00:00',
    jours_disponibles VARCHAR(100) DEFAULT 'Lun,Mar,Mer,Jeu,Ven',
    tarif_consultation DECIMAL(10,2) DEFAULT 200.00,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (specialite_id) REFERENCES specialites(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Table: patients
-- ============================================================
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cin VARCHAR(20) DEFAULT NULL,
    date_naissance DATE DEFAULT NULL,
    sexe ENUM('H', 'F') DEFAULT NULL,
    adresse VARCHAR(255) DEFAULT NULL,
    ville VARCHAR(100) DEFAULT NULL,
    groupe_sanguin VARCHAR(5) DEFAULT NULL,
    allergies TEXT,
    antecedents TEXT,
    contact_urgence VARCHAR(20) DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: rendez_vous
-- ============================================================
CREATE TABLE rendez_vous (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    medecin_id INT NOT NULL,
    date_rdv DATE NOT NULL,
    heure_rdv TIME NOT NULL,
    motif VARCHAR(255) DEFAULT NULL,
    statut ENUM('en_attente', 'confirme', 'annule', 'termine') NOT NULL DEFAULT 'en_attente',
    notes_admin VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (medecin_id) REFERENCES medecins(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Table: dossiers_medicaux
-- ============================================================
CREATE TABLE dossiers_medicaux (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    medecin_id INT NOT NULL,
    rendez_vous_id INT DEFAULT NULL,
    date_consultation DATE NOT NULL,
    diagnostic TEXT,
    traitement TEXT,
    ordonnance TEXT,
    notes TEXT,
    document_path VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (medecin_id) REFERENCES medecins(id) ON DELETE CASCADE,
    FOREIGN KEY (rendez_vous_id) REFERENCES rendez_vous(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Table: factures
-- ============================================================
CREATE TABLE factures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_facture VARCHAR(30) NOT NULL UNIQUE,
    patient_id INT NOT NULL,
    rendez_vous_id INT DEFAULT NULL,
    montant DECIMAL(10,2) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    statut ENUM('payee', 'impayee', 'annulee') NOT NULL DEFAULT 'impayee',
    mode_paiement ENUM('especes', 'carte', 'virement', 'assurance') DEFAULT NULL,
    date_facture DATE NOT NULL,
    date_paiement DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (rendez_vous_id) REFERENCES rendez_vous(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ============================================================
-- Données de départ : spécialités
-- ============================================================
INSERT INTO specialites (nom, icone, description) VALUES
('Médecine générale', 'stethoscope', 'Consultations générales et suivi santé'),
('Pédiatrie', 'child', 'Soins médicaux pour enfants'),
('Cardiologie', 'heart', 'Diagnostic et traitement des maladies cardiaques'),
('Laboratoire', 'flask', 'Analyses médicales et examens biologiques'),
('Dermatologie', 'user-md', 'Soins de la peau'),
('Gynécologie', 'female', 'Santé de la femme');

-- ============================================================
-- Compte Admin par défaut (mot de passe: Admin@123)
-- ============================================================
INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES
('Admin', 'Clinique', 'admin@clinique-sante.ma', '0523123456', '$2y$10$ZSdKDsRM5brPtQ5UdNKVdOiYm7ZuJELlLgQG5pcdV1A7wXYB8XNgi', 'admin');

-- ============================================================
-- Médecins de démonstration (mot de passe pour tous : Medecin@123)
-- Sert à ce que la liste "Nos médecins" et le formulaire de prise
-- de rendez-vous ne soient pas vides dès l'installation.
-- ============================================================
INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES
('El Amrani', 'Youssef', 'y.elamrani@clinique-sante.ma', '0661112233', '$2y$10$wty68CkGl8NzJLPGpzXiKeQMT.JnPGRdoUUiA2VT3T23kapawwbGa', 'medecin');
SET @med1 = LAST_INSERT_ID();

INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES
('Bensouda', 'Nadia', 'n.bensouda@clinique-sante.ma', '0662223344', '$2y$10$wty68CkGl8NzJLPGpzXiKeQMT.JnPGRdoUUiA2VT3T23kapawwbGa', 'medecin');
SET @med2 = LAST_INSERT_ID();

INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES
('Tazi', 'Karim', 'k.tazi@clinique-sante.ma', '0663334455', '$2y$10$wty68CkGl8NzJLPGpzXiKeQMT.JnPGRdoUUiA2VT3T23kapawwbGa', 'medecin');
SET @med3 = LAST_INSERT_ID();

INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES
('Chraibi', 'Salma', 's.chraibi@clinique-sante.ma', '0664445566', '$2y$10$wty68CkGl8NzJLPGpzXiKeQMT.JnPGRdoUUiA2VT3T23kapawwbGa', 'medecin');
SET @med4 = LAST_INSERT_ID();

INSERT INTO users (nom, prenom, email, telephone, password, role) VALUES
('Idrissi', 'Hamza', 'h.idrissi@clinique-sante.ma', '0665556677', '$2y$10$wty68CkGl8NzJLPGpzXiKeQMT.JnPGRdoUUiA2VT3T23kapawwbGa', 'medecin');
SET @med5 = LAST_INSERT_ID();

INSERT INTO medecins (user_id, specialite_id, num_ordre, description, horaire_debut, horaire_fin, jours_disponibles, tarif_consultation) VALUES
(@med1, 1, 'MG-1024', 'Médecin généraliste avec 10 ans d''expérience, spécialisé dans le suivi santé global.', '09:00:00', '17:00:00', 'Lun,Mar,Mer,Jeu,Ven', 200.00),
(@med2, 2, 'PED-2045', 'Pédiatre dévouée au suivi de la santé des enfants de 0 à 15 ans.', '09:00:00', '16:00:00', 'Lun,Mar,Mer,Jeu', 250.00),
(@med3, 3, 'CARD-3312', 'Cardiologue spécialisé dans le diagnostic et le traitement des maladies cardiovasculaires.', '10:00:00', '18:00:00', 'Lun,Mer,Ven', 350.00),
(@med4, 5, 'DERM-4187', 'Dermatologue spécialisée dans les soins de la peau et les traitements esthétiques médicaux.', '09:00:00', '15:00:00', 'Mar,Jeu,Ven', 280.00),
(@med5, 4, 'LAB-5290', 'Responsable du laboratoire d''analyses médicales et examens biologiques.', '08:00:00', '16:00:00', 'Lun,Mar,Mer,Jeu,Ven', 150.00);
