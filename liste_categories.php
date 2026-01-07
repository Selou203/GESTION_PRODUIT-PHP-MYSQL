<?php
//if (session_status() === PHP_SESSION_NONE) session_start();
include 'db.php';
include 'auth.php';

// Supprimer une catégorie (si aucun produit associé)
if (isset($_GET['delete'])) {
    $check = $pdo->prepare("SELECT COUNT(*) FROM produit WHERE categorie_id=?");
    $check->execute([$_GET['delete']]);
    if ($check->fetchColumn() == 0) {
        $stmt = $pdo->prepare("DELETE FROM categorie WHERE id=?");
        $stmt->execute([$_GET['delete']]);
        $_SESSION['flash'] = 'Catégorie supprimée avec succès.';
    } else {
        $_SESSION['flash'] = 'Impossible de supprimer : des produits sont associés à cette catégorie.';
    }
    header('Location: liste_categories.php');
    exit;
}

$categories = $pdo->query("SELECT * FROM categorie")->fetchAll();
?>

<link rel="stylesheet" href="css/style.css">
<h2>Liste des Catégories</h2>
<?php if (!empty($_SESSION['flash'])): ?>
    <p class="flash"><?= htmlspecialchars($_SESSION['flash']) ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>

<p><a class="muted-link" href="categorie.php">Ajouter une catégorie</a></p>

<table border="1">
    <tr><th>id</th><th>libelle</th><th>Action</th></tr>
    <?php foreach ($categories as $c): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= htmlspecialchars($c['libelle']) ?></td>
            <td>
                <a href="modifier.php?type=categorie&id=<?= $c['id'] ?>">Modifier</a>
                &nbsp;|&nbsp;
                <a href="?delete=<?= $c['id'] ?>" onclick="return confirm('Supprimer cette catégorie ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
