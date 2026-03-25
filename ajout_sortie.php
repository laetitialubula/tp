<?php
require 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $produit_id = $_POST['produit_id'];
    $quantite = $_POST['quantite'];
    $date_sortie = $_POST['date_sortie'];

    // Vérifier le stock
    $stmt = $pdo->prepare("SELECT stock FROM produits WHERE id = ?");
    $stmt->execute([$produit_id]);
    $stock = $stmt->fetchColumn();

    if ($stock >= $quantite) {
        // Insérer la sortie
        $stmt = $pdo->prepare("INSERT INTO sorties (produit_id, quantite, date_sortie) VALUES (?, ?, ?)");
        $stmt->execute([$produit_id, $quantite, $date_sortie]);

        // Mettre à jour le stock
        $stmt = $pdo->prepare("UPDATE produits SET stock = stock - ? WHERE id = ?");
        $stmt->execute([$quantite, $produit_id]);

        echo "<p>Sortie ajoutée avec succès.</p>";
    } else {
        echo "<p>Stock insuffisant.</p>";
    }
}

// Récupérer les produits
$stmt = $pdo->query("SELECT id, nom FROM produits");
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter Sortie</title>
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
        <h2>Ajouter une Sortie</h2>
        <form method="post">
            <label for="produit_id">Produit :</label>
            <select name="produit_id" id="produit_id" required>
                <?php foreach ($produits as $produit): ?>
                    <option value="<?php echo $produit['id']; ?>"><?php echo $produit['nom']; ?></option>
                <?php endforeach; ?>
            </select>
            <label for="quantite">Quantité :</label>
            <input type="number" name="quantite" id="quantite" required>
            <label for="date_sortie">Date de sortie :</label>
            <input type="date" name="date_sortie" id="date_sortie" required>
            <button type="submit">Ajouter</button>
        </form>
    </div>
</body>
</html>