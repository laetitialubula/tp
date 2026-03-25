<?php
require 'connexion.php';

$stmt = $pdo->query("SELECT p.nom, SUM(s.quantite) as total_sortie FROM sorties s JOIN produits p ON s.produit_id = p.id GROUP BY p.id, p.nom ORDER BY total_sortie DESC");
$etats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>État des Sorties</title>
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
        <h2>État des Sorties</h2>
        <table>
            <tr>
                <th>Produit</th>
                <th>Total Sortie</th>
            </tr>
            <?php foreach ($etats as $etat): ?>
                <tr>
                    <td><?php echo $etat['nom']; ?></td>
                    <td><?php echo $etat['total_sortie']; ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</body>
</html>