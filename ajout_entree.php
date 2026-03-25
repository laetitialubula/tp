<?php
require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produit_id = $_POST['produit_id'];
    $quantite = $_POST['quantite'];
    $date_entree = $_POST['date_entree'];

    // Insérer l'entrée
    $stmt = $pdo->prepare("INSERT INTO entrees (produit_id, quantite, date_entree) VALUES (?, ?, ?)");
    $stmt->execute([$produit_id, $quantite, $date_entree]);

    // Mettre à jour le stock
    $stmt = $pdo->prepare("UPDATE produits SET stock = stock + ? WHERE id = ?");
    $stmt->execute([$quantite, $produit_id]);

    echo "<p>Entrée ajoutée avec succès.</p>";
}

// Récupérer les produits pour le select
$stmt = $pdo->query("SELECT id, nom FROM produits");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Entrée</title>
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
        <h2>Ajouter une Entrée</h2>
        <form method="post">
            <label for="produit_id">Produit :</label>
            <select name="produit_id" id="produit_id" required>
                <?php foreach ($produits as $produit): ?>
                    <option value="<?php echo $produit['id']; ?>"><?php echo $produit['nom']; ?></option>
                <?php endforeach; ?>
            </select>
            <label for="quantite">Quantité :</label>
            <input type="number" name="quantite" id="quantite" required>
            <label for="date_entree">Date d'entrée :</label>
            <input type="date" name="date_entree" id="date_entree" required>
            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>
</html>