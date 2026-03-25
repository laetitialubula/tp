# Gestion des Entrées et Sorties

Application web en PHP procédural pour gérer les entrées, sorties et commandes dans une entreprise commerciale.

## Prérequis

- XAMPP (ou WAMP/LAMP) installé
- PHP avec extension PDO activée
- MySQL

## Installation

1. Copiez le dossier du projet dans `c:\xampp\htdocs\` (ou le répertoire htdocs de votre serveur local).

2. Démarrez XAMPP et activez Apache et MySQL.

3. Ouvrez phpMyAdmin (http://localhost/phpmyadmin).

4. Créez une nouvelle base de données nommée `gestion_stock` (ou utilisez le nom dans connexion.php).

5. Importez le fichier `database.sql` dans phpMyAdmin :
   - Sélectionnez la base de données.
   - Allez dans l'onglet "Importer".
   - Choisissez le fichier `database.sql`.
   - Cliquez sur "Exécuter".

6. Accédez à l'application via http://localhost/tp/index.php.

## Fonctionnalités

- Ajouter et lister les entrées
- Ajouter et lister les sorties (avec vérification du stock)
- Ajouter et lister les commandes
- État des sorties (total par produit)
- Gestion automatique du stock (bonus)

## Structure des fichiers

- `connexion.php` : Connexion à la base de données
- `index.php` : Page d'accueil
- `ajout_entree.php` : Ajouter une entrée
- `liste_entrees.php` : Liste des entrées
- `ajout_sortie.php` : Ajouter une sortie
- `liste_sorties.php` : Liste des sorties
- `ajout_commande.php` : Ajouter une commande
- `liste_commandes.php` : Liste des commandes
- `etat_sorties.php` : État des sorties
- `style.css` : Styles CSS
- `database.sql` : Script SQL pour la base de données