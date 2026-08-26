<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Site Gishora';
}
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Site Gishora</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <h1>Site Gishora</h1>
        
    </div>
</header>
<nav class="main-nav">
    <div class="container">
        <a href="index.php">Accueil</a>
        <a href="gallery.php">Galerie</a>
        <a href="index.php">Découvrir</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <span class="nav-user">Connecté(e) : <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a href="logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="login.php">Connexion</a>
            <a href="register.php">Inscription</a>
        <?php endif; ?>
    </div>
</nav>
<?php if ($flash): ?>
    <div class="flash flash-<?php echo htmlspecialchars($flash['type']); ?>">
        <?php echo htmlspecialchars($flash['message']); ?>
    </div>
<?php endif; ?>
<main class="container">
