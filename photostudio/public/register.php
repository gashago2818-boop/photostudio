<?php
require dirname(__DIR__) . '/includes/init.php';
require dirname(__DIR__).'/includes/registration.php';
if ($user) { header('Location: cabinet.php'); exit; }
$errors = array();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$name,$email,$phone,$pass,$errors] = registration_fields();
    if (!$errors) {
        try {
            $st = db()->prepare('INSERT INTO users (name, email, phone, password_hash) VALUES (?, ?, ?, ?)');
            $st->execute(array($name, $email, $phone, password_hash($pass, PASSWORD_DEFAULT)));
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)db()->lastInsertId();
            $_SESSION['flash'] = 'Регистрация прошла успешно. Добро пожаловать!';
            after_login();
        } catch (PDOException $error) {
            if (($error->errorInfo[1] ?? null) != 1062) throw $error;
            $errors[] = 'Этот email уже зарегистрирован.';
        }
    }
}
$title = 'Регистрация — Спортивный клуб «Темп»';
include dirname(__DIR__) . '/includes/header.php';
?>
<section class="wrap block">
  <h1>Регистрация</h1>
  <form class="form" method="post" action="register.php" ><?= csrf_field() ?>
    <?php if ($errors): ?><div class="err"><ul><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <label for="name">Имя</label><input id="name" name="name" value="<?= old('name') ?>">
    <label for="email">Email</label><input id="email" name="email" type="email" value="<?= old('email') ?>">
    <label for="phone">Телефон</label><input id="phone" name="phone" value="<?= old('phone') ?>" placeholder="+7 900 000-00-00">
    <label for="password">Пароль</label><input id="password" name="password" type="password">
    <label for="password2">Повторите пароль</label><input id="password2" name="password2" type="password">
    <button class="btn" type="submit">Зарегистрироваться</button>
    <p class="hint">Уже есть аккаунт? <a href="login.php">Войти</a></p>
  </form>
</section>
<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
