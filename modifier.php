<?php
include 'db.php';
include 'auth.php';

// Déterminer le type (produit|categorie) et l'id
$type = isset($_GET['type']) ? $_GET['type'] : null;
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$type || !$id || !in_array($type, ['produit', 'categorie'])) {
    echo "Paramètres invalides.";
    exit;
}

// Traitement du formulaire de mise à jour
if (isset($_POST['update'])) {
    if ($type === 'categorie') {
        $libelle = trim($_POST['libelle']);
        $stmt = $pdo->prepare("UPDATE categorie SET libelle = ?, update_at = NOW() WHERE id = ?");
        $stmt->execute([$libelle, $id]);
        $_SESSION['flash'] = 'Catégorie modifiée avec succès.';
        header('Location: liste_categories.php');
        exit;
    } else { // produit
        $libelle = trim($_POST['libelle']);
        $prix = floatval($_POST['prix']);
        $quantite = intval($_POST['quantite']);
        $stmt = $pdo->prepare("UPDATE Produit SET libelle = ?, prix = ?, quantite = ? WHERE id = ?");
        $stmt->execute([$libelle, $prix, $quantite, $id]);
        $_SESSION['flash'] = 'Produit modifié avec succès.';
        header('Location: liste_produits.php');
        exit;
    }
}

// Récupérer l'enregistrement
if ($type === 'categorie') {
    $stmt = $pdo->prepare("SELECT * FROM categorie WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo "Catégorie introuvable.";
        exit;
    }
} else {
    $stmt = $pdo->prepare("SELECT * FROM Produit WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        echo "Produit introuvable.";
        exit;
    }
}
?>

<link rel="stylesheet" href="css/style.css">

<h2>Modifier <?php echo ($type === 'categorie') ? 'Catégorie' : 'Produit'; ?></h2>

<form method="post">
    <label>Libellé</label>
    <input type="text" name="libelle" value="<?php echo htmlspecialchars($row['libelle']); ?>" required>

    <?php if ($type === 'produit'): ?>
        <label>Prix</label>
        <input type="number" step="0.01" name="prix" value="<?php echo htmlspecialchars($row['prix']); ?>" required>

        <label>Quantité</label>
        <input type="number" name="quantite" value="<?php echo htmlspecialchars($row['quantite']); ?>" required>
    <?php endif; ?>

    <button type="submit" name="update">Enregistrer</button>
</form>

<p>
    <?php if ($type === 'categorie'): ?>
        <a href="liste_categories.php">Retour à la liste des catégories</a>
    <?php else: ?>
        <a href="liste_produits.php">Retour à la liste des produits</a>
    <?php endif; ?>
</p>
