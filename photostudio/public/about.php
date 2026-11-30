<?php
require dirname(__DIR__) . '/includes/init.php';
$title = 'О студии — Фотостудия «Кадр»';
$halls = array_unique(array_column(studio_services(), 'hall'));
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="wrap block">
  <h1>О студии</h1>
  <p class="lead">«Кадр» — учебная фотостудия колледжа. Здесь можно снять портрет, семейную или предметную фотосессию и получить готовые обработанные снимки в течение пяти дней.</p>
  <div class="two">
    <div>
      <h2>Что мы предлагаем</h2>
      <ul class="plain">
        <li>Студийное оборудование: импульсный свет, цветные и белые фоны</li>
        <li>Помощь фотографа с позированием</li>
        <li>Ретушь и цветокоррекция включены в стоимость</li>
        <li>Готовые фото в электронном виде</li>
      </ul>
    </div>
    <div>
      <h2>Наши залы</h2>
      <ul class="plain">
        <?php foreach ($halls as $hall): ?><li><?= h($hall) ?></li><?php endforeach; ?>
      </ul>
      <h2>Контакты</h2>
      <?php foreach (db()->query("SELECT title,body FROM materials WHERE kind='contacts' ORDER BY id DESC") as $contact): ?>
        <h3><?= h($contact['title']) ?></h3><p><?= nl2br(h($contact['body'])) ?></p>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
