<?php
require dirname(__DIR__).'/includes/init.php';
$section = $_GET['section'] ?? '';
$day = $_GET['day'] ?? '';
if (($section !== '' && !preg_match('/^[1-9]\d*$/D',$section)) ||
    ($day !== '' && !preg_match('/^[1-7]$/D',$day))) reject(400,'Неверный фильтр.');
$rows = lessons($section,$day);
if (isset($_GET['fragment'])) {
    include dirname(__DIR__).'/includes/schedule-table.php';
    exit;
}
$title = 'Расписание съёмок — фотостудия «Кадр»';
include dirname(__DIR__).'/includes/header.php';
?>
<section class="wrap block"><h1>Расписание съёмок</h1>
<form id="filters" action="schedule.php" class="row g-2">
<label class="col-sm">Услуга<select class="form-select" name="section"><option value="">Все услуги</option>
<?php foreach (sections() as $item): ?><option value="<?= (int)$item['id'] ?>" <?= $section == $item['id'] ? 'selected' : '' ?>><?= h($item['name']) ?></option><?php endforeach; ?></select></label>
<label class="col-sm">День недели<select class="form-select" name="day"><option value="">Все дни</option>
<?php foreach ([1=>'Понедельник','Вторник','Среда','Четверг','Пятница','Суббота','Воскресенье'] as $id=>$label): ?><option value="<?= $id ?>" <?= $day == $id ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></label>
<div><button class="btn">Применить</button> <a id="reset" href="schedule.php">Сбросить</a></div></form>
<div id="results" aria-live="polite"><?php include dirname(__DIR__).'/includes/schedule-table.php'; ?></div></section>
<script src="vendor/jquery.min.js"></script><script src="schedule.js"></script>
<?php include dirname(__DIR__).'/includes/footer.php'; ?>
