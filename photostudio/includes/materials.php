<?php
$query = db()->prepare('SELECT title,body FROM materials WHERE kind=? ORDER BY id DESC');
$query->execute([$kind]);
include __DIR__.'/header.php';
?>
<section class="wrap block"><h1><?= h($title) ?></h1>
<?php foreach ($query as $article): ?><article><h2><?= h($article['title']) ?></h2><p><?= nl2br(h($article['body'])) ?></p></article><?php endforeach; ?>
</section>
<?php include __DIR__.'/footer.php'; ?>
