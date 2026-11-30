<?php
$dayOfVisit = date('Y-m-d');
$firstView = ($_SESSION['visit_day'] ?? '') !== $dayOfVisit;
db()->prepare('INSERT INTO traffic(day,views,visits) VALUES(?,1,?)
    ON DUPLICATE KEY UPDATE views=views+1, visits=visits+?')
    ->execute([$dayOfVisit,(int)$firstView,(int)$firstView]);
$_SESSION['visit_day'] = $dayOfVisit;
$descriptions = [
    'index.php'=>'Услуги фотостудии «Кадр» в Тюмени и ближайшие свободные съёмки.',
    'services.php'=>'Описание услуг, стоимость и продолжительность съёмок.',
    'schedule.php'=>'Расписание съёмок с выбором услуги и дня недели.',
    'register.php'=>'Создайте аккаунт для записи на съёмки.',
    'login.php'=>'Войдите, чтобы записаться на съёмку и посмотреть свои заявки.',
    'cabinet.php'=>'Даты, комментарии и статусы ваших заявок.',
    'book.php'=>'Выберите свободную съёмку и оставьте комментарий фотографу.',
    'about.php'=>'Адрес, телефон и часы работы фотостудии.',
    'news.php'=>'Новости и объявления фотостудии.',
    'shop.php'=>'Каталог фотопродукции с ценами.',
    'cart.php'=>'Количество и стоимость выбранной фотопродукции.',
    'xml.php'=>'Пример недельного расписания в виде таблицы и списка.',
    'admin.php'=>'Редактирование материалов и расписания студии.',
];
$description = $descriptions[basename($_SERVER['SCRIPT_NAME'])] ?? $title;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h(isset($title) ? $title : 'Фотостудия «Кадр»') ?></title>
<meta name="description" content="<?= h($description ?? $title) ?>">
<link rel="stylesheet" href="vendor/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="top">
  <div class="wrap bar">
    <a class="logo" href="index.php"><span>◐</span> Кадр</a>
    <nav class="nav flex-wrap">
      <?php foreach (['index.php' => 'Главная', 'about.php' => 'О студии и контакты', 'services.php' => 'Услуги', 'schedule.php' => 'Расписание', 'shop.php' => 'Магазин', 'news.php' => 'Новости', 'xml.php' => 'XML'] as $url => $label): ?>
        <a href="<?= $url ?>" class="<?= $url === basename($_SERVER['SCRIPT_NAME']) ? 'on' : '' ?>"><?= $label ?></a>
      <?php endforeach; ?>
    </nav>

    <div class="auth">
      <?php if ($user): ?>
        <a href="cabinet.php"><?= h($user['name']) ?></a> <form method="post" action="logout.php"><?= csrf_field() ?><button class="linkbtn">Выйти</button></form>
        <?php if ($user['role'] !== 'member'): ?><a href="admin.php">Управление</a><?php endif; ?>
      <?php else: ?>
        <a href="login.php">Войти</a> <a href="register.php">Регистрация</a>
      <?php endif; ?>
    </div>
    <a class="cartlink" href="cart.php">Корзина<?php if (function_exists('cart_count') && cart_count() > 0): ?> <b><?= cart_count() ?></b><?php endif; ?></a>
    <a class="btn" href="book.php">Записаться</a>
  </div>
</header>
<main>
