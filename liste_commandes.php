<?php
require 'connexion.php';

$stmt = $pdo->query("SELECT c.id, p.nom, c.quantite, c.date_commande FROM commandes c JOIN produits p ON c.produit_id = p.id ORDER BY c.date_commande DESC");
$commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Commandes</title>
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
        <h2>Liste des Commandes</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Date de commande</th>
            </tr>
            <?php foreach ($commandes as $commande): ?>
                <tr>
                    <td><?php echo $commande['id']; ?></td>
                    <td><?php echo $commande['nom']; ?></td>
                    <td><?php echo $commande['quantite']; ?></td>
                    <td><?php echo $commande['date_commande']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>