<?php
require 'connexion.php';

$stmt = $pdo->query("SELECT s.id, p.nom, s.quantite, s.date_sortie FROM sorties s JOIN produits p ON s.produit_id = p.id ORDER BY s.date_sortie DESC");
$sorties = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Sorties</title>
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
        <h2>Liste des Sorties</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Date de sortie</th>
            </tr>
            <?php foreach ($sorties as $sortie): ?>
                <tr>
                    <td><?php echo $sortie['id']; ?></td>
                    <td><?php echo $sortie['nom']; ?></td>
                    <td><?php echo $sortie['quantite']; ?></td>
                    <td><?php echo $sortie['date_sortie']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>