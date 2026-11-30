<?php
require dirname(__DIR__) . '/includes/init.php';
$selectedShootId = filter_var($_POST['lesson'] ?? $_GET['lesson'] ?? '', FILTER_VALIDATE_INT);
if (!$user && $selectedShootId) {
    $_SESSION['lesson'] = $selectedShootId;
}
require_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $comment = trim(post('comment'));
    if (mb_strlen($comment) > 255) {
        $error = 'Комментарий не длиннее 255 символов.';
    } else {
        // При одновременной записи вторую заявку отклонит уникальный индекс в БД.
        $query = db()->prepare('INSERT INTO bookings(user_id,service_id,shoot_date,shoot_time,comment)
            SELECT ?,l.service_id,DATE(starts_at),TIME(starts_at),? FROM lessons l
            JOIN services s ON s.id=l.service_id WHERE l.id=? AND s.listed=1 AND starts_at>?');
        try {
            $query->execute([$user['id'], $comment, $selectedShootId ?: 0, date('Y-m-d H:i:s')]);
            if ($query->rowCount()) {
                $_SESSION['flash'] = 'Заявка на съёмку принята.';
                header('Location: cabinet.php');
                exit;
            }
            $error = 'Выберите предстоящую съёмку.';
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? 0) != 1062) throw $exception;
            $error = 'Это время уже занято. Выберите другую съёмку.';
        }
    }
}
$available = array_filter(upcoming_shoots(), fn($shoot) => $shoot['free']);
if ($selectedShootId && !in_array($selectedShootId, array_column($available, 'id')) && !$error) {
    $error = 'Выбранная съёмка уже недоступна.';
}
$title = 'Запись на съёмку — фотостудия «Кадр»';
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="wrap block"><h1>Запись на съёмку</h1>
<?php if ($error): ?><p role="alert"><?= h($error) ?></p><?php endif; ?>
<?php if (!$available): ?><p>Свободных съёмок пока нет.</p><?php else: ?>
<form method="post" class="form"><?= csrf_field() ?>
<label for="lesson">Съёмка по тюменскому времени</label>
<select required id="lesson" name="lesson" class="form-select"><option value="">Выберите съёмку</option>
<?php foreach ($available as $shoot): ?>
<option value="<?= (int)$shoot['id'] ?>" <?= $selectedShootId == $shoot['id'] ? 'selected' : '' ?>><?= h($shoot['name'].' · '.substr($shoot['starts_at'],0,16).' · '.$shoot['hall'].' · '.money($shoot['price'])) ?></option>
<?php endforeach; ?></select>
<label for="comment">Комментарий</label><textarea class="form-control" id="comment" name="comment" maxlength="255"><?= old('comment') ?></textarea>
<button class="btn">Записаться</button></form><?php endif; ?></section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
