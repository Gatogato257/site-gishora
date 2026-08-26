<?php
require 'config.php';

$files = glob(__DIR__ . '/images/*');
$images = [];
foreach ($files as $file) {
    if (!is_file($file)) {
        continue;
    }
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
        $images[] = $file;
    }
}
sort($images);


$pageTitle = 'Galerie';
include 'header.php';
?>
<section class="gallery-hero">
    <h2>Galerie de Gishora</h2>
    <p>Images et souvenirs du site touristique pour inspirer votre visite.</p>
</section>
<section class="gallery-grid">
    <?php if (empty($images)): ?>
        <div class="gallery-empty">
            <p>Aucune image n'est encore disponible dans la galerie.</p>
            <p>Ajoutez des fichiers dans le dossier <code>images/</code> pour les afficher ici.</p>
        </div>
    <?php else: ?>
        <?php foreach ($images as $imagePath): ?>
            <?php $imageUrl = 'images/' . basename($imagePath); ?>
            <article class="gallery-item">
                <img src="<?php echo htmlspecialchars($imageUrl); ?>" alt="Image de Gishora">
                <div class="gallery-caption">Photo de Gishora</div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<?php include 'footer.php';
