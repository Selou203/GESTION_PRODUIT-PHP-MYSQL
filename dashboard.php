
<?php
include 'db.php';
include 'auth.php';

$nbProduits = $pdo->query("SELECT COUNT(*) FROM produit")->fetchColumn();
$nbCategories = $pdo->query("SELECT COUNT(*) FROM categorie")->fetchColumn();
$nbUsers = $pdo->query("SELECT COUNT(*) FROM utilisateur")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style2.css">
</head>
<body>
<main class="dashboard">
    <header class="dash-header">
        <h2>Tableau de Bord</h2>
        </header> 


 <section class="cards">
        <div class="card">
            <div class="card-value"><?= $nbProduits ?></div>
            <div class="card-label">Produits</div>
        </div>
        <div class="card">
            <div class="card-value"><?= $nbCategories ?></div>
            <div class="card-label">Catégories</div>
        </div>
        <div class="card">
            <div class="card-value"><?= $nbUsers ?></div>
            <div class="card-label">Utilisateurs</div>
        </div>
    </section>

<nav class="dash-nav">
    <a href="produit.php">Gérer Produits</a> |
    <a href="categorie.php">Gérer Catégories</a> |
    <a href="utilisateur.php">Voir Utilisateurs</a>
</nav>
</body>
</html>