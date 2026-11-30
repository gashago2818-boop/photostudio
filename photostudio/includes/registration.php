<?php
function registration_fields() {
    $name = trim(post('name'));
    $email = trim(post('email'));
    $phone = trim(post('phone'));
    $pass = post('password');

    $digits = preg_replace('/\D/', '', $phone);
    $errors = [];
    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Введите имя (от 2 до 100 символов).';
    }
    if (strlen($email) > 120 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный email.';
    }
    if (!preg_match('/^\+?[0-9\s\-()]{10,19}$/D', $phone) || !preg_match('/^[0-9]{10,15}$/D', $digits)) {
        $errors[] = 'Введите телефон в формате +7 900 000-00-00.';
    }
    if (strlen($pass) < 6 || strlen($pass) > 72) {
        $errors[] = 'Пароль должен содержать от 6 до 72 байт.';
    }
    if ($pass !== post('password2')) {
        $errors[] = 'Пароли не совпадают.';
    }

    return [$name, $email, $phone, $pass, $errors];
}
