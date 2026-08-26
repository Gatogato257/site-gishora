<?php
require 'config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($username === '' || $password === '' || $confirm === '') {
        $errors[] = 'Veuillez remplir tous les champs.';
    } elseif ($password !== $confirm) {
        $errors[] = 'Les mots de passe ne correspondent pas.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $errors[] = 'Ce nom d\'utilisateur est déjà pris.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, created_at) VALUES (?, ?, NOW())');
            $stmt->execute([$username, $passwordHash]);
            flash('Inscription réussie. Vous pouvez maintenant vous connecter.', 'success');
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Inscription';
include 'header.php';
?>
<section class="auth-box">
    <h2>Inscription</h2>
    <?php if (!empty($errors)): ?>
        <div class="errors">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form method="post" action="register.php">
        <label>Nom d'utilisateur</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required>
        <label>Mot de passe</label>
        <input type="password" name="password" required>
        <label>Confirmez le mot de passe</label>
        <input type="password" name="confirm_password" required>
        <button type="submit">S'inscrire</button>
    </form>
</section>
<?php include 'footer.php';
