<?php
require dirname(__DIR__) . '/includes/init.php';
require_login();
if (!in_array($user['role'], ['admin','editor'], true)) reject(403,'Доступ ограничен.');
require dirname(__DIR__) . '/includes/editor.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $error = save_content($user['role']);
    if (!$error) {
        $_SESSION['flash'] = 'Изменения сохранены.';
        header('Location: admin.php');
        exit;
    }
}
$title = 'Управление фотостудией «Кадр»';
include dirname(__DIR__) . '/includes/header.php';
function form_fields($action,$id) {
    echo csrf_field(), '<input type="hidden" name="action" value="',h($action),'"><input type="hidden" name="id" value="',(int)$id,'">';
}
?>
<section class="wrap block"><h1>Управление фотостудией</h1><p role="status"><?= h($error ?: flash()) ?></p>
<h2>Материалы</h2>
<?php $materials = db()->query('SELECT * FROM materials ORDER BY id')->fetchAll();
$materials[] = ['id'=>0,'kind'=>'news','title'=>'','body'=>''];
foreach ($materials as $item): ?>
<form method="post" class="form"><?php form_fields('material',$item['id']); ?>
<label>Раздел <select name="kind"><option value="news">Новости</option><option value="contacts" <?= $item['kind']==='contacts'?'selected':'' ?>>Контакты</option></select></label>
<label>Заголовок <input name="title" required maxlength="100" value="<?= h($item['title']) ?>"></label>
<label>Текст <textarea required name="body"><?= h($item['body']) ?></textarea></label><button class="btn"><?= $item['id']?'Сохранить':'Добавить материал' ?></button></form>
<?php endforeach; ?>
<h2>Услуги</h2>
<?php $sections = studio_services(); foreach ($sections as $item): ?>
<form class="form" method="post"><?php form_fields('section',$item['id']); ?><label><?= h($item['name']) ?><textarea name="description" maxlength="255" required><?= h($item['description']) ?></textarea></label><button class="btn">Сохранить описание</button></form>
<?php endforeach; ?>
<h2>Расписание</h2>
<?php $items = db()->query('SELECT * FROM lessons WHERE starts_at>=CURRENT_DATE ORDER BY starts_at')->fetchAll();
$items[] = ['id'=>0,'starts_at'=>'','service_id'=>0]; foreach ($items as $item): ?>
<form method="post" class="form"><?php form_fields('lesson',$item['id']); ?>
<label>Услуга <select name="section"><?php foreach ($sections as $section): ?><option value="<?= (int)$section['id'] ?>" <?= $item['service_id']==$section['id']?'selected':'' ?>><?= h($section['name']) ?></option><?php endforeach; ?></select></label>
<label>Начало <input required type="datetime-local" name="starts" value="<?= h(str_replace(' ','T',substr($item['starts_at'],0,16))) ?>"></label><button class="btn"><?= $item['id']?'Сохранить съёмку':'Добавить съёмку' ?></button></form>
<?php endforeach; ?>
<?php if ($user['role']==='admin'): ?><h2>Права пользователей</h2>
<?php foreach (db()->query("SELECT id,email,role FROM users WHERE role<>'admin' ORDER BY email") as $account): ?>
<form class="form" method="post"><?php form_fields('role',$account['id']); ?><label><?= h($account['email']) ?><select name="role"><option value="member">Участник</option><option value="editor" <?= $account['role']==='editor'?'selected':'' ?>>Редактор</option></select></label><button class="btn">Сохранить права</button></form>
<?php endforeach; endif; ?></section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
