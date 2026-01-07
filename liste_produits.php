<?php
include 'db.php';
include 'auth.php';
?>
<link rel="stylesheet" href="css/style.css">


<?php if (!empty($_SESSION['flash'])): ?>
    <p class="flash"><?= htmlspecialchars($_SESSION['flash']) ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
<?php
$produits = $pdo->query("SELECT p.*, c.libelle AS categorie FROM Produit p LEFT JOIN Categorie c ON p.categorie_id=c.id")->fetchAll();
?>

<h2>Liste des Produits</h2>
<?php if (!empty($_SESSION['flash'])): ?>
    <p style="color:green"><?= htmlspecialchars($_SESSION['flash']) ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>


<table border="1">
    <tr>
        <th>Nom</th>
        <th>Prix</th>
        <th>Quantité</th>
        <th>Action</th></tr>
    <?php foreach ($produits as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['libelle']) ?></td>
            <td><?= $p['prix'] ?></td>
            <td><?= $p['quantite'] ?></td>
            <td>
                <a href="modifier.php?type=produit&id=<?= $p['id'] ?>">Modifier</a>
                &nbsp;|&nbsp;
                <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<p><a href="produit.php">Ajouter un produit</a></p>
