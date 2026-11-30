<?php
require dirname(__DIR__).'/includes/init.php';
$selected = filter_var($_POST['lesson'] ?? $_GET['lesson'] ?? '', FILTER_VALIDATE_INT);
if (!$user && $selected) $_SESSION['lesson'] = $selected;
require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = trim(post('comment'));
    if (mb_strlen($comment) > 255) {
        $error = 'Комментарий не длиннее 255 символов.';
    } else {
        // Insert only from a published future lesson. The unique active-time key
        // arbitrates competing inserts and permits a replacement after cancellation.
        $query = db()->prepare('INSERT INTO bookings(user_id,service_id,shoot_date,shoot_time,comment)
            SELECT ?,l.service_id,DATE(starts_at),TIME(starts_at),? FROM lessons l
            JOIN services s ON s.id=l.service_id WHERE l.id=? AND s.listed=1 AND starts_at>?');
        try {
            $query->execute([$user['id'], $comment, $selected ?: 0, date('Y-m-d H:i:s')]);
            if ($query->rowCount()) {
                $_SESSION['flash'] = 'Заявка на занятие принята.';
                header('Location: cabinet.php');
                exit;
            }
            $error = 'Выберите предстоящее занятие.';
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? 0) != 1062) throw $exception;
            $error = 'Это время уже занято. Выберите другое занятие.';
        }
    }
}
$available = array_filter(lessons(), fn($lesson) => $lesson['free']);
if ($selected && !in_array($selected, array_column($available, 'id')) && !$error) {
    $error = 'Выбранное занятие уже недоступно.';
}
$title = 'Запись на занятие — клуб «Темп»';
include dirname(__DIR__).'/includes/header.php';
?>
<section class="wrap block"><h1>Запись на занятие</h1>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif; ?>
<?php if (!$available): ?><p>Свободных занятий пока нет.</p><?php else: ?>
<form method="post" class="form"><?= csrf_field() ?>
<label for="lesson">Занятие по тюменскому времени</label>
<select required id="lesson" name="lesson" class="form-select"><option value="">Выберите занятие</option>
<?php foreach ($available as $lesson): ?>
<option value="<?= (int)$lesson['id'] ?>" <?= $selected == $lesson['id'] ? 'selected' : '' ?>><?= h($lesson['name'].' · '.substr($lesson['starts_at'],0,16).' · '.$lesson['hall'].' · '.money($lesson['price'])) ?></option>
<?php endforeach; ?></select>
<label for="comment">Комментарий</label><textarea class="form-control" id="comment" name="comment" maxlength="255"><?= old('comment') ?></textarea>
<button class="btn">Записаться</button></form><?php endif; ?></section>
<?php include dirname(__DIR__).'/includes/footer.php'; ?>
