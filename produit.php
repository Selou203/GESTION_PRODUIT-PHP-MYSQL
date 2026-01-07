<?php
//if (session_status() === PHP_SESSION_NONE) session_start();
include 'db.php';
include 'auth.php';

// Ajouter un produit
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO Produit (libelle, prix, quantite,  created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute([$_POST['libelle'], $_POST['prix'], $_POST['quantite']]);
    $_SESSION['flash'] = 'Produit ajouté avec succès.';
    header('Location: liste_produits.php');
    exit;
}

// (la gestion de la liste et suppression a été déplacée dans liste_produits.php)
?>
<link rel="stylesheet" href="css/style.css">

<h2>Gestion des Produits</h2>
<form method="post">
    <input type="text" name="libelle" placeholder="Libellé" required>
    <input type="number" name="prix" placeholder="Prix" required>
    <input type="number" name="quantite" placeholder="Quantité" required>
    
    
    <button type="submit" name="add">Ajouter</button>
</form>

<p><a href="liste_produits.php">Voir la liste des produits</a></p>
