<?php
include 'db.php';
session_start();
$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE email=?");
        $stmt->execute([$_POST['email']]);
        $user = $stmt->fetch();

        if ($user && password_verify($_POST['password'], $user['password'])) {
                $_SESSION['user'] = $user;
                header("Location: dashboard.php");
                exit;
        } else {
                $error = 'Identifiants incorrects.';
        }
}
?>
<link rel="stylesheet" href="css/style.css">

<div class="login-container">
    <div class="login-card">
        <h2>Connexion</h2>
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Mot de passe" required>
            <input type="text" name="prenom" placeholder="Prenom">
            <input type="text" name="nom" placeholder="Nom">
            <div class="actions">
                <button type="submit">Connexion</button>
                <a class="muted-link" href="register.php">S'inscrire</a>
            </div>
        </form>
    </div>
</div>