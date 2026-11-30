<?php
require dirname(__DIR__) . '/includes/init.php';
$services = sections();
$title = 'Секции и цены — Спортивный клуб «Темп»';
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="wrap block">
  <h1>Секции и цены</h1>
  <div class="table-responsive"><table class="table tbl">
    <thead><tr><th>Секция</th><th>Зал</th><th>Длительность</th><th>Цена</th></tr></thead>
    <tbody>
    <?php foreach ($services as $s): ?>
      <tr>
        <td><b><?= h($s['name']) ?></b><br><span class="muted"><?= h($s['desc']) ?></span></td>
        <td><?= h($s['hall']) ?></td>
        <td><?= $s['duration'] ?> мин</td>
        <td><?= number_format($s['price'], 0, '', ' ') ?> ₽</td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
