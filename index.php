<?php
require 'config.php';

$stmt = $pdo->query('SELECT id, title, slug, content FROM pages ORDER BY created_at DESC');
$pages = $stmt->fetchAll();

$imageFiles = glob(__DIR__ . '/images/*');
$homeImages = [];
foreach ($imageFiles as $file) {
    if (!is_file($file)) {
        continue;
    }
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        $homeImages[] = 'images/' . basename($file);
    }
}
$homeImages = array_slice($homeImages, 0, 2);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['home_image_comment'])) {
    if (empty($_SESSION['user_id'])) {
        flash('Vous devez être connecté pour commenter une image.', 'warning');
        header('Location: index.php');
        exit;
    }

    $imageFilename = basename($_POST['image_filename'] ?? '');
    $commentText = trim($_POST['comment'] ?? '');

    if ($imageFilename === '' || $commentText === '') {
        flash('Le commentaire et l\'image doivent être renseignés.', 'warning');
        header('Location: index.php');
        exit;
    }

    $validImages = array_map('basename', $homeImages);
    if (!in_array($imageFilename, $validImages, true)) {
        flash('Image invalide.', 'warning');
        header('Location: index.php');
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO image_comments (image_filename, user_id, comment_text, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$imageFilename, $_SESSION['user_id'], $commentText]);
    flash('Votre commentaire pour l\'image a été ajouté.', 'success');
    header('Location: index.php');
    exit;
}

$homeImageComments = [];
if (!empty($homeImages)) {
    $placeholders = implode(',', array_fill(0, count($homeImages), '?'));
    $imageBasenames = array_map('basename', $homeImages);
    $commentStmt = $pdo->prepare('SELECT image_filename, comment_text, created_at, user_id FROM image_comments WHERE image_filename IN (' . $placeholders . ') ORDER BY created_at DESC');
    $commentStmt->execute($imageBasenames);
    while ($row = $commentStmt->fetch()) {
        $homeImageComments[$row['image_filename']][] = $row;
    }
}

$pageTitle = 'Accueil';
include 'header.php';
?>
<section class="hero">
    <h2>Bienvenue sur le site touristique Gishora</h2>
    <p>Découvrez les lieux, l'histoire et les activités locales.</p>
</section>
<section class="home-images">
    <?php if (!empty($homeImages)): ?>
        <?php foreach ($homeImages as $src): ?>
            <?php $imageFilename = basename($src);
                  $imageComments = $homeImageComments[$imageFilename] ?? [];
            ?>
            <article class="home-image-card">
                <img src="<?php echo htmlspecialchars($src); ?>" alt="Image de Gishora">
                <section class="comments-section">
                    <h4>Commentaires</h4>
                    <?php if (!empty($imageComments)): ?>
                        <?php foreach ($imageComments as $comment): ?>
                            <div class="comment">
                                <p><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
                                <small>Par <?php echo htmlspecialchars($_SESSION['username'] ?? 'Invité'); ?> le <?php echo htmlspecialchars($comment['created_at']); ?></small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Aucun commentaire pour cette image.</p>
                    <?php endif; ?>
                </section>
                <section class="comment-form">
                    <h4>Commenter cette image</h4>
                    <?php if (!empty($_SESSION['user_id'])): ?>
                        <form method="post" action="index.php">
                            <input type="hidden" name="home_image_comment" value="1">
                            <input type="hidden" name="image_filename" value="<?php echo htmlspecialchars($imageFilename); ?>">
                            <textarea name="comment" rows="3" required></textarea>
                            <button type="submit">Envoyer</button>
                        </form>
                    <?php else: ?>
                        <p>Connectez-vous pour commenter cette image. <a href="login.php">Connexion</a></p>
                    <?php endif; ?>
                </section>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="home-images-empty">
            Ajoutez deux images dans le dossier <code>images/</code> pour les afficher ici.
        </div>
    <?php endif; ?>
</section>
<section class="history-section">
    <h2>Histoire du site Gishora</h2>
    <p>Le site Gishora a été créé pour promouvoir un lien touristique unique, présenter les richesses culturelles et inviter les visiteurs à découvrir l'histoire et les activités de la région.</p>
    <p>Il offre un espace d'information dynamique où les visiteurs peuvent consulter des pages thématiques, s'inscrire en tant que membre et partager leurs impressions par des commentaires. Le site met l'accent sur l'authenticité locale, la mémoire du lieu et l'expérience touristique.</p>
</section>
<section class="page-list">
    <?php if (empty($pages)): ?>
        <p>Aucun contenu n'est encore publié. Revenez bientôt.</p>
    <?php else: ?>
        <?php foreach ($pages as $page): ?>
            <article class="page-card">
                <h3><?php echo htmlspecialchars($page['title']); ?></h3>
                <p><?php echo nl2br(htmlspecialchars(substr($page['content'], 0, 220))); ?>...</p>
                <a class="button" href="page.php?slug=<?php echo urlencode($page['slug']); ?>">Lire la suite</a>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<?php include 'footer.php';
