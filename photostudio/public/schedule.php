<?php
require dirname(__DIR__) . '/includes/init.php';

$serviceId = $_GET['section'] ?? '';
$day = $_GET['day'] ?? '';
if ($serviceId !== '' && !preg_match('/^[1-9]\d*$/D', $serviceId)) {
    reject(400, 'Неверная услуга.');
}
if ($day !== '' && !preg_match('/^[1-7]$/D', $day)) {
    reject(400, 'Неверный день недели.');
}
$shoots = upcoming_shoots($serviceId, $day);
if (isset($_GET['fragment'])) {
    include dirname(__DIR__) . '/includes/schedule-table.php';
    exit;
}

$weekdays = [1 => 'Понедельник', 'Вторник', 'Среда', 'Четверг', 'Пятница', 'Суббота', 'Воскресенье'];
$title = 'Расписание съёмок — фотостудия «Кадр»';
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="wrap block">
  <h1>Расписание съёмок</h1>
  <form id="filters" action="schedule.php" class="form">
    <label for="service">Услуга</label>
    <select id="service" name="section">
      <option value="">Все услуги</option>
      <?php foreach (studio_services() as $service): ?>
        <option value="<?= (int)$service['id'] ?>" <?= $serviceId == $service['id'] ? 'selected' : '' ?>>
          <?= h($service['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <label for="day">День недели</label>
    <select id="day" name="day">
      <option value="">Все дни</option>
      <?php foreach ($weekdays as $number => $name): ?>
        <option value="<?= $number ?>" <?= $day == $number ? 'selected' : '' ?>><?= $name ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn">Применить</button>
    <a id="reset" href="schedule.php">Сбросить</a>
  </form>
  <div id="results" aria-live="polite">
    <?php include dirname(__DIR__) . '/includes/schedule-table.php'; ?>
  </div>
</section>
<script src="vendor/jquery.min.js"></script>
<script src="schedule.js"></script>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
