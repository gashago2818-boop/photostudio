<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (!str_ends_with($path, '/') && basename($path) !== 'index.php') {
    http_response_code(404);
    exit('Страница не найдена.');
}
require dirname(__DIR__) . '/includes/init.php';
$title = 'Спортивный клуб «Темп» — спортивные секции в Тюмени';
$services = sections();
$upcoming = array_slice(array_filter(lessons(), fn($lesson) => $lesson['free']), 0, 3);
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="hero">
  <div class="wrap">
    <h1>Тренировки в клубе «Темп»</h1>
    <p>Йога, бадминтон и силовая подготовка в Тюмени. Выберите секцию и время занятия.</p>
    <a class="btn big" href="book.php">Записаться</a>
  </div>
</section>
<section class="wrap block">
  <h2>Секции</h2>
  <div class="grid">
    <?php foreach ($services as $s): ?>
      <article class="card">
        <div class="ph" style="--h:<?= $s['id'] * 52 ?>"></div>
        <h3><?= h($s['name']) ?></h3>
        <p class="muted"><?= h($s['hall']) ?> · <?= $s['duration'] ?> мин</p>
        <p class="price">от <?= number_format($s['price'], 0, '', ' ') ?> ₽</p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<section class="wrap block">
  <h2>Ближайшие свободные занятия</h2>
  <ul class="list">
    <?php if (!$upcoming): ?><li>Свободных занятий пока нет.</li><?php endif; ?>
    <?php foreach ($upcoming as $lesson): ?>
      <li><?= h(format_date($lesson['starts_at'])) ?>, <?= h(substr($lesson['starts_at'],11,5)) ?>
        <b><?= h($lesson['name']) ?></b> <?= h($lesson['hall']) ?>
        <a class="btn small" href="book.php?lesson=<?= (int)$lesson['id'] ?>">Записаться</a></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php include dirname(__DIR__).'/includes/footer.php'; ?>
