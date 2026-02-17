-- ================================
-- BNGRC - Base de Données Complète
-- Gestion des Ressources, Dons et Stocks
-- ================================

-- ================================
-- CREATION DE LA BASE DE DONNEES
-- ================================
CREATE DATABASE IF NOT EXISTS bngrc;

USE bngrc;

-- ================================
-- CREATION DES TABLES PRINCIPALES
-- ================================

CREATE TABLE region (
    id_region INT PRIMARY KEY AUTO_INCREMENT,
    nom_region VARCHAR(255) NOT NULL
);

CREATE TABLE ville (
    id_ville INT PRIMARY KEY AUTO_INCREMENT,
    nom_ville VARCHAR(255) NOT NULL,
    id_region INT,
    FOREIGN KEY (id_region) REFERENCES region(id_region)
);

CREATE TABLE type_ressources (
    id_type INT PRIMARY KEY AUTO_INCREMENT,
    nom_type VARCHAR(255) NOT NULL,
    unites VARCHAR(255) NOT NULL
);

CREATE TABLE ressources (
    id_ressource INT PRIMARY KEY AUTO_INCREMENT,
    nom_ressource VARCHAR(255) NOT NULL,
    id_type INT,
    prix_unitaire DECIMAL(12, 2) DEFAULT 0,
    FOREIGN KEY (id_type) REFERENCES type_ressources(id_type)
);

CREATE TABLE quantite_dm (
    id_quantite_dm INT PRIMARY KEY AUTO_INCREMENT,
    demande INT,
    dons INT
);

CREATE TABLE besoins (
    id_besoin INT PRIMARY KEY AUTO_INCREMENT,
    id_ville INT,
    id_type INT,
    id_ressource INT,
    id_quantite_dm INT,
    numero_ordre INT,
    date_besoin DATE,
    libelle VARCHAR(255),
    prix_unitaire DECIMAL(12, 2),
    FOREIGN KEY (id_ville) REFERENCES ville(id_ville),
    FOREIGN KEY (id_ressource) REFERENCES ressources(id_ressource),
    FOREIGN KEY (id_type) REFERENCES type_ressources(id_type),
    FOREIGN KEY (id_quantite_dm) REFERENCES quantite_dm(id_quantite_dm)
);

CREATE TABLE don (
    id_don INT PRIMARY KEY AUTO_INCREMENT,
    id_ville INT,
    id_type INT,
    id_ressource INT,
    id_besoin INT NULL,
    quantite_donnee INT,
    date_don DATE,
    donateur VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (id_ville) REFERENCES ville(id_ville),
    FOREIGN KEY (id_type) REFERENCES type_ressources(id_type),
    FOREIGN KEY (id_ressource) REFERENCES ressources(id_ressource),
    FOREIGN KEY (id_besoin) REFERENCES besoins(id_besoin)
);

CREATE TABLE stock (
    id_stock INT PRIMARY KEY AUTO_INCREMENT,
    id_ressource INT,
    quantite_stock INT,
    FOREIGN KEY (id_ressource) REFERENCES ressources(id_ressource)
);

CREATE TABLE don_argent (
    id_don_argent INT PRIMARY KEY AUTO_INCREMENT,
    id_ville INT,
    montant DECIMAL(15, 2) NOT NULL,
    donateur VARCHAR(255) DEFAULT NULL,
    date_don DATE NOT NULL,
    FOREIGN KEY (id_ville) REFERENCES ville(id_ville)
);

CREATE TABLE achat (
    id_achat INT PRIMARY KEY AUTO_INCREMENT,
    id_besoin INT NOT NULL,
    id_ville INT NOT NULL,
    id_ressource INT NOT NULL,
    quantite INT NOT NULL,
    prix_unitaire DECIMAL(12, 2) NOT NULL,
    montant_total DECIMAL(15, 2) NOT NULL,
    date_achat DATE NOT NULL,
    FOREIGN KEY (id_besoin) REFERENCES besoins(id_besoin),
    FOREIGN KEY (id_ville) REFERENCES ville(id_ville),
    FOREIGN KEY (id_ressource) REFERENCES ressources(id_ressource)
);

CREATE TABLE vente (
    id_vente INT PRIMARY KEY AUTO_INCREMENT,
    id_ressource INT NOT NULL,
    quantite_vendue INT NOT NULL,
    prix_unitaire_vente DECIMAL(12, 2) NOT NULL,
    montant_total DECIMAL(15, 2) NOT NULL,
    date_vente DATE NOT NULL,
    FOREIGN KEY (id_ressource) REFERENCES ressources(id_ressource)
);

CREATE TABLE commission (
    id_commission INT PRIMARY KEY AUTO_INCREMENT,
    pourcentage DECIMAL(5, 2) NOT NULL DEFAULT 10.00,
    description VARCHAR(255) DEFAULT NULL,
    date_mise_a_jour TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE banque (
    id_banque INT PRIMARY KEY AUTO_INCREMENT,
    solde DECIMAL(15, 2) NOT NULL DEFAULT 0,
    date_mise_a_jour TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ================================
-- INSERTIONS DE DONNEES
-- ================================

-- Régions
INSERT INTO region (nom_region) VALUES
('Analamanga'),
('Atsinanana'),
('Haute Matsiatra'),
('Boeny'),
('Anosy'),
('Alaotra-Mangoro');

-- Villes
INSERT INTO ville (nom_ville, id_region) VALUES
('Antananarivo', 1),
('Toamasina', 2),
('Fianarantsoa', 3),
('Mahajanga', 4),
('Taolagnaro', 5),
('Ambatondrazaka', 6),
('Mananjary', 3),
('Farafangana', 3),
('Nosy Be', 4),
('Morondava', 4);

-- Types de ressources
INSERT INTO type_ressources (nom_type, unites) VALUES
('Alimentaire', 'kg'),
('Médical', 'unité'),
('Hydraulique', 'litre'),
('Logement d''urgence', 'unité'),
('Vêtements', 'pièce'),
('Matériaux de construction', 'unité'),
('Électricité', 'unité'),
('Argent', 'Ar');

-- Ressources avec prix unitaires
INSERT INTO ressources (nom_ressource, id_type, prix_unitaire) VALUES
('Riz blanc', 1, 2500),
('Huile alimentaire', 1, 8000),
('Boîtes de conserve', 1, 3500),
('Farine', 1, 2000),
('Kits de premiers secours', 2, 45000),
('Antibiotiques', 2, 15000),
('Sérum physiologique', 2, 8000),
('Eau potable', 3, 500),
('Tentes familiales', 4, 250000),
('Bâches de protection', 4, 35000),
('Couvertures', 5, 25000),
('Moustiquaires', 5, 12000),
('Riz (kg)', 1, 3000),
('Eau (L)', 3, 1000),
('Tôle', 6, 25000),
('Bâche', 4, 15000),
('Argent', 8, 1),
('Huile (L)', 1, 6000),
('Clous (kg)', 6, 8000),
('Bois', 6, 10000),
('Haricots', 1, 4000),
('Groupe électrogène', 7, 6750000);

-- Quantités demandées (besoins) - en ordre selon les besoins
DELETE FROM quantite_dm;
INSERT INTO quantite_dm (id_quantite_dm, demande, dons) VALUES
(1, 200, 0),
(2, 40, 0),
(3, 6000000, 0),
(4, 1500, 0),
(5, 300, 0),
(6, 80, 0),
(7, 4000000, 0),
(8, 150, 0),
(9, 500, 0),
(10, 8000000, 0),
(11, 700, 0),
(12, 12000000, 0),
(13, 10000000, 0),
(14, 1000, 0),
(15, 180, 0),
(16, 3, 0),
(17, 800, 0),
(18, 200, 0),
(19, 60, 0),
(20, 1200, 0),
(21, 600, 0),
(22, 150, 0),
(23, 120, 0),
(24, 30, 0),
(25, 120, 0),
(26, 100, 0);

-- Besoins (triés par numéro d'ordre)
DELETE FROM besoins;
INSERT INTO besoins (id_besoin, id_ville, id_type, id_ressource, id_quantite_dm, numero_ordre, date_besoin, libelle, prix_unitaire) VALUES
(1, 2, 6, 16, 1, 1, '2026-02-15', 'Bâche', 15000),
(2, 9, 6, 15, 2, 2, '2026-02-15', 'Tôle', 25000),
(3, 7, 8, 17, 3, 3, '2026-02-15', 'Argent', 1),
(4, 2, 1, 14, 4, 4, '2026-02-15', 'Eau (L)', 1000),
(5, 9, 1, 13, 5, 5, '2026-02-15', 'Riz (kg)', 3000),
(6, 7, 6, 15, 6, 6, '2026-02-15', 'Tôle', 25000),
(7, 9, 8, 17, 7, 7, '2026-02-15', 'Argent', 1),
(8, 8, 6, 16, 8, 8, '2026-02-16', 'Bâche', 15000),
(9, 7, 1, 13, 9, 9, '2026-02-15', 'Riz (kg)', 3000),
(10, 8, 8, 17, 10, 10, '2026-02-16', 'Argent', 1),
(11, 10, 1, 13, 11, 11, '2026-02-16', 'Riz (kg)', 3000),
(12, 2, 8, 17, 12, 12, '2026-02-16', 'Argent', 1),
(13, 10, 8, 17, 13, 13, '2026-02-16', 'Argent', 1),
(14, 8, 1, 14, 14, 14, '2026-02-15', 'Eau (L)', 1000),
(15, 10, 6, 16, 15, 15, '2026-02-16', 'Bâche', 15000),
(16, 2, 6, 22, 16, 16, '2026-02-15', 'Groupe électrogène', 6750000),
(17, 2, 1, 13, 17, 17, '2026-02-16', 'Riz (kg)', 3000),
(18, 9, 1, 21, 18, 18, '2026-02-16', 'Haricots', 4000),
(19, 7, 6, 19, 19, 19, '2026-02-16', 'Clous (kg)', 8000),
(20, 10, 1, 14, 20, 20, '2026-02-15', 'Eau (L)', 1000),
(21, 8, 1, 13, 21, 21, '2026-02-16', 'Riz (kg)', 3000),
(22, 10, 6, 20, 22, 22, '2026-02-15', 'Bois', 10000),
(23, 2, 6, 15, 23, 23, '2026-02-16', 'Tôle', 25000),
(24, 9, 6, 19, 24, 24, '2026-02-16', 'Clous (kg)', 8000),
(25, 7, 1, 18, 25, 25, '2026-02-16', 'Huile (L)', 6000),
(26, 8, 6, 20, 26, 26, '2026-02-15', 'Bois', 10000);



-- Stock (dons reçus)
INSERT INTO stock (id_ressource, quantite_stock) VALUES
(13, 2400),   -- Riz (kg) - 400 + 2000
(14, 5600),   -- Eau (L) - 600 + 5000
(15, 350),    -- Tôle - 50 + 300
(16, 570),    -- Bâche - 70 + 500
(21, 188);    -- Haricots - 100 + 88

-- Dons en nature et matériel
INSERT INTO don (id_don, id_ville, id_type, id_ressource, id_besoin, quantite_donnee, date_don, donateur) VALUES
(1, NULL, 1, 13, NULL, 400, '2026-02-16', NULL),
(2, NULL, 3, 14, NULL, 600, '2026-02-16', NULL),
(3, NULL, 6, 15, NULL, 50, '2026-02-17', NULL),
(4, NULL, 4, 16, NULL, 70, '2026-02-17', NULL),
(5, NULL, 1, 21, NULL, 100, '2026-02-17', NULL),
(6, NULL, 1, 13, NULL, 2000, '2026-02-18', NULL),
(7, NULL, 6, 15, NULL, 300, '2026-02-18', NULL),
(8, NULL, 3, 14, NULL, 5000, '2026-02-18', NULL),
(9, NULL, 4, 16, NULL, 500, '2026-02-19', NULL),
(10, NULL, 1, 21, NULL, 88, '2026-02-17', NULL);

-- Dons en argent
INSERT INTO don_argent (id_don_argent, id_ville, montant, donateur, date_don) VALUES
(1, NULL, 5000000, NULL, '2026-02-16'),
(2, NULL, 3000000, NULL, '2026-02-16'),
(3, NULL, 4000000, NULL, '2026-02-17'),
(4, NULL, 1500000, NULL, '2026-02-17'),
(5, NULL, 6000000, NULL, '2026-02-17'),
(6, NULL, 20000000, NULL, '2026-02-19');

-- Commission (10% par défaut)
INSERT INTO commission (pourcentage, description) VALUES
(10.00, 'Commission standard pour les ventes');

-- Banque (total argent reçu)
INSERT INTO banque (solde) VALUES
(39500000);

-- ================================
-- RESSOURCES SUPPLEMENTAIRES (NON UTILISEES - pour les ventes)
-- ================================

-- Nouvelles ressources d'excédent
INSERT INTO ressources (nom_ressource, id_type, prix_unitaire) VALUES
('Riz complet', 1, 2800),
('Sucre', 1, 3500),
('Savon de toilette', 1, 1200),
('Pâtes alimentaires', 1, 2200),
('Lait en poudre', 1, 4500),
('Gants de protection', 2, 800),
('Masques chirurgicaux', 2, 150),
('Bandes compressions', 2, 3000),
('Thermomètres digitaux', 2, 5500),
('Génératrices portables', 3, 450000),
('Panneaux solaires', 3, 350000),
('Lampes LED', 3, 12000),
('Matelas gonflables', 4, 45000),
('Chaises pliantes', 4, 8000),
('Cordes et fixations', 4, 5000),
('T-shirts', 5, 3500),
('Pantalons', 5, 8000),
('Chaussures de travail', 5, 15000);

-- Stock pour ressources non utilisées (excédents)
INSERT INTO stock (id_ressource, quantite_stock) VALUES
(13, 8000),    -- Riz complet
(14, 5000),    -- Sucre
(15, 12000),   -- Savon de toilette
(16, 10000),   -- Pâtes alimentaires
(17, 2500),    -- Lait en poudre
(18, 15000),   -- Gants de protection
(19, 50000),   -- Masques chirurgicaux
(20, 3000),    -- Bandes compressions
(21, 800),     -- Thermomètres digitaux
(22, 45),      -- Génératrices portables
(23, 30),      -- Panneaux solaires
(24, 200),     -- Lampes LED
(25, 120),     -- Matelas gonflables
(26, 500),     -- Chaises pliantes
(27, 2000),    -- Cordes et fixations
(28, 800),     -- T-shirts
(29, 600),     -- Pantalons
(30, 400);     -- Chaussures de travail

-- ================================
-- FIN DU FICHIER
-- ================================
