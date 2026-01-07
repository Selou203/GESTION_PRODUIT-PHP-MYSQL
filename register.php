<?php
include 'db.php';

$error = null;
$success = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $error = 'Tous les champs sont requis.';
    } else {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateur WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            $error = 'Cet email est déjà utilisé.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO utilisateur (nom,prenom,email, password, created_at,update_at) VALUES (?, ?, ?, ?, NOW(),NOW())");
            $stmt->execute([$nom, $prenom, $email, $hash]);
            $success = 'Compte créé avec succès. Vous pouvez vous connecter.';
        }
    }
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="register-card">
    <h2>Créer un compte</h2>
    <?php if ($error): ?>
        <div class="form-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="form-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post" action="register.php">
        <div class="form-row">
            <label>Nom</label>
            <input type="text" name="nom" value="<?= isset($_POST['nom']) ? htmlspecialchars($_POST['nom']) : '' ?>" required>
        </div>
        <div class="form-row">
            <label>Prénom</label>
            <input type="text" name="prenom" value="<?= isset($_POST['prenom']) ? htmlspecialchars($_POST['prenom']) : '' ?>" required>
        </div>
        <div class="form-row">
            <label>Email</label>
            <input type="email" name="email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
        </div>
        <div class="form-row">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">S'inscrire</button>
            <a href="login.php" class="btn-secondary">Se connecter</a>
        </div>

        <div class="form-note">En vous inscrivant, vous acceptez les conditions.</div>
    </form>
</div>

