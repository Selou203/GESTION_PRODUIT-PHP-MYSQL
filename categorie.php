<?php
//if (session_status() === PHP_SESSION_NONE) session_start();
include 'db.php';
include 'auth.php';

// Ajouter une catégorie
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO categorie (libelle, update_at, created_at) VALUES (?, NOW(), NOW())");
    $stmt->execute([$_POST['libelle']]);
    $_SESSION['flash'] = 'Catégorie ajoutée avec succès.';
    header('Location: liste_categories.php');
    exit;
}
?>

<link rel="stylesheet" href="css/style.css">

<h2>Gestion des Catégories</h2>
<form method="post">
    <input type="text" name="libelle" placeholder="Nom" required>
    <button type="submit" name="add">Ajouter</button>
</form>

<p><a class="muted-link" href="liste_categories.php">Voir la liste des catégories</a></p>
