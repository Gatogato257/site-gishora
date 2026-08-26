<?php
require 'config.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, content FROM pages WHERE slug = ?');
$stmt->execute([$slug]);
$page = $stmt->fetch();
if (!$page) {
    header('HTTP/1.0 404 Not Found');
    $pageTitle = 'Page introuvable';
    include 'header.php';
    echo '<p>La page demandée est introuvable.</p>';
    include 'footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_SESSION['user_id'])) {
        flash('Vous devez vous connecter pour poster un commentaire.', 'warning');
        header('Location: login.php');
        exit;
    }

    $commentText = trim($_POST['comment'] ?? '');
    if ($commentText === '') {
        flash('Le commentaire ne peut pas être vide.', 'warning');
        header('Location: page.php?slug=' . urlencode($slug));
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO comments (page_id, user_id, comment_text, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->execute([$page['id'], $_SESSION['user_id'], $commentText]);
    flash('Votre commentaire a été ajouté.', 'success');
    header('Location: page.php?slug=' . urlencode($slug));
    exit;
}

$commentStmt = $pdo->prepare('SELECT c.comment_text, c.created_at, u.username FROM comments c JOIN users u ON c.user_id = u.id WHERE c.page_id = ? ORDER BY c.created_at DESC');
$commentStmt->execute([$page['id']]);
$comments = $commentStmt->fetchAll();

$pageTitle = $page['title'];
include 'header.php';
?>
<article class="page-detail">
    <h2><?php echo htmlspecialchars($page['title']); ?></h2>
    <div class="page-content">
        <?php echo nl2br(htmlspecialchars($page['content'])); ?>
    </div>
</article>
<section class="comments-section">
    <h3>Commentaires</h3>
    <?php if (!empty($comments)): ?>
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <p><?php echo nl2br(htmlspecialchars($comment['comment_text'])); ?></p>
                <small>Par <?php echo htmlspecialchars($comment['username']); ?> le <?php echo htmlspecialchars($comment['created_at']); ?></small>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Aucun commentaire pour le moment.</p>
    <?php endif; ?>
</section>
<section class="comment-form">
    <h3>Poster un commentaire</h3>
    <?php if (!empty($_SESSION['user_id'])): ?>
        <form method="post" action="page.php?slug=<?php echo urlencode($slug); ?>">
            <textarea name="comment" rows="5" required></textarea>
            <button type="submit">Envoyer</button>
        </form>
    <?php else: ?>
        <p>Seuls les membres peuvent commenter. <a href="login.php">Connectez-vous</a> ou <a href="register.php">inscrivez-vous</a>.</p>
    <?php endif; ?>
</section>
<?php include 'footer.php';
