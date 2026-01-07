<?php
include 'db.php';
include 'auth.php';

// Supprimer un utilisateur (optionnel, réservé à l'admin)
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM Utilisateur WHERE id=?");
    $stmt->execute([$_GET['delete']]);
}

// Traiter la mise à jour d'un utilisateur
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE Utilisateur SET nom = ?, prenom = ?, email = ? WHERE id = ?");
    $stmt->execute([$_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['id']]);
    header('Location: utilisateur.php');
    exit;
}

// Récupérer un utilisateur pour l'édition
$editUser = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT id, nom, prenom, email FROM Utilisateur WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $editUser = $stmt->fetch();
}

// Liste des utilisateurs
$users = $pdo->query("SELECT id, nom,prenom, email,password,update_at, created_at FROM Utilisateur")->fetchAll();
?>

<link rel="stylesheet" href="css/style.css">
<div class="container">
<h2>Gestion des Utilisateurs</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nom </th>
        <th>prenom </th>
        <th>Email</th>
        <th>Date création</th>
        <th>Action</th>
    </tr>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nom']) ?></td>
            <td><?= htmlspecialchars($u['prenom']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= $u['created_at'] ?></td>
            <td class="table-actions">
                <a href="?edit=<?= $u['id'] ?>" class="btn btn-edit">Modifier</a>
                &nbsp;
                <a href="?delete=<?= $u['id'] ?>" class="btn btn-delete" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>

<?php if ($editUser): ?>
    <div class="container">
        <h3>Modifier l'utilisateur #<?= $editUser['id'] ?></h3>
        <form method="post" action="utilisateur.php">
            <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
            <div>
                <label>Nom</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($editUser['nom']) ?>" required>
            </div>
            <div>
                <label>Prénom</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($editUser['prenom']) ?>" required>
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($editUser['email']) ?>" required>
            </div>
            <div>
                <button type="submit" name="update">Enregistrer</button>
                <a href="utilisateur.php">Annuler</a>
            </div>
        </form>
    </div>
<?php endif; ?>
</div>
