<?php
require 'connexion.php';

$stmt = $pdo->query("SELECT e.id, p.nom, e.quantite, e.date_entree FROM entrees e JOIN produits p ON e.produit_id = p.id ORDER BY e.date_entree DESC");
$entrees = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Entrées</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Gestion des Entrées et Sorties</h1>
    </header>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="ajout_entree.php">Ajouter Entrée</a>
        <a href="liste_entrees.php">Liste Entrées</a>
        <a href="ajout_sortie.php">Ajouter Sortie</a>
        <a href="liste_sorties.php">Liste Sorties</a>
        <a href="ajout_commande.php">Ajouter Commande</a>
        <a href="liste_commandes.php">Liste Commandes</a>
        <a href="etat_sorties.php">État des Sorties</a>
    </nav>
    <div class="container">
        <h2>Liste des Entrées</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Date d'entrée</th>
            </tr>
            <?php foreach ($entrees as $entree): ?>
                <tr>
                    <td><?php echo $entree['id']; ?></td>
                    <td><?php echo $entree['nom']; ?></td>
                    <td><?php echo $entree['quantite']; ?></td>
                    <td><?php echo $entree['date_entree']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>