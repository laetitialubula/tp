-- Création de la base de données
CREATE DATABASE IF NOT EXISTS gestion_stock;
USE gestion_stock;

-- Table des produits
CREATE TABLE produits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    stock INT DEFAULT 0
);

-- Table des entrées
CREATE TABLE entrees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    date_entree DATE NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);

-- Table des sorties
CREATE TABLE sorties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    date_sortie DATE NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);

-- Table des commandes
CREATE TABLE commandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produit_id INT NOT NULL,
    quantite INT NOT NULL,
    date_commande DATE NOT NULL,
    FOREIGN KEY (produit_id) REFERENCES produits(id)
);

-- Insertion de données de test
INSERT INTO produits (nom, stock) VALUES
('Ordinateur portable', 10),
('Clavier', 50),
('Souris', 30);

INSERT INTO entrees (produit_id, quantite, date_entree) VALUES
(1, 5, '2023-01-01'),
(2, 20, '2023-01-02');

INSERT INTO sorties (produit_id, quantite, date_sortie) VALUES
(1, 2, '2023-01-03'),
(3, 10, '2023-01-04');

INSERT INTO commandes (produit_id, quantite, date_commande) VALUES
(1, 3, '2023-01-05'),
(2, 15, '2023-01-06');