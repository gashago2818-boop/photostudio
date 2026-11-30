<?php
require dirname(__DIR__) . '/includes/init.php';
require_login();

$query = db()->prepare('SELECT b.id, b.shoot_date, b.shoot_time, b.comment, b.status, s.name AS service, s.hall, s.price
                     FROM bookings b JOIN services s ON s.id = b.service_id
                     WHERE b.user_id = ? ORDER BY b.shoot_date, b.shoot_time');
$query->execute(array($user['id']));
$bookings = $query->fetchAll();
$statuses = array('new' => 'Новая', 'confirmed' => 'Подтверждена', 'cancelled' => 'Отменена');
$notice = flash();
$title = 'Личный кабинет — Фотостудия «Кадр»';
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="wrap block">
  <h1>Личный кабинет</h1>
  <?php if ($notice): ?><div class="note"><?= h($notice) ?></div><?php endif; ?>
  <p><b><?= h($user['name']) ?></b><br><span class="muted"><?= h($user['email']) ?> · <?= h($user['phone']) ?></span></p>
  <h2 class="day">Мои заявки</h2>
  <?php if (!$bookings): ?>
    <p>У вас пока нет заявок. <a href="book.php">Записаться на съёмку</a></p>
  <?php else: ?>
    <table class="table tbl">
      <thead><tr><th>Дата и время</th><th>Услуга</th><th>Цена</th><th>Статус</th></tr></thead>
      <?php foreach ($bookings as $booking): ?>
        <tr>
          <td><?= h(format_date($booking['shoot_date'])) ?>, <?= h(substr($booking['shoot_time'], 0, 5)) ?></td>
          <td><b><?= h($booking['service']) ?></b><br><span class="muted"><?= h($booking['hall']) ?><?= $booking['comment'] ? ' · ' . h($booking['comment']) : '' ?></span></td>
          <td><?= (int)$booking['price'] ?> ₽</td>
          <td><span class="st"><?= h($statuses[$booking['status']] ?? $booking['status']) ?></span></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <a class="btn" href="book.php">Новая заявка</a>
  <?php endif; ?>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
