<?php
require_once __DIR__.'/format.php';
require_once __DIR__.'/schedule.php';
require_once __DIR__.'/cart.php';
require_once __DIR__.'/db.php';
require_once __DIR__.'/products.php';
date_default_timezone_set('Asia/Yekaterinburg');
ini_set('display_errors', '0');
ob_start();
set_exception_handler(function (Throwable $error) {
    ob_clean();
    error_log((string)$error);
    http_response_code(503);
    echo 'Сервис временно недоступен. Попробуйте позже.';
});
session_start(['cookie_httponly'=>true, 'cookie_samesite'=>'Lax',
    'cookie_secure'=>isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'use_strict_mode'=>true]);
function reject($code, $message) {
    http_response_code($code);
    exit($message);
}
foreach (array_merge(array_values($_GET), array_values($_POST)) as $value) {
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || str_contains($value, "\0")) {
        reject(400, 'Некорректное значение поля.');
    }
}
function post($key) { return $_POST[$key] ?? ''; }
function old($key) { return h(post($key)); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' &&
    (!isset($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], post('csrf')))) {
    reject(403, 'Форма устарела. Обновите страницу.');
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function csrf_field() {
    return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">';
}
$user = null;
if (isset($_SESSION['user_id'])) {
    $query = db()->prepare('SELECT id,name,email,phone,role FROM users WHERE id=?');
    $query->execute([$_SESSION['user_id']]);
    $user = $query->fetch() ?: null;
}
function require_login() {
    global $user;
    if (!$user) {
        $_SESSION['flash'] = 'Войдите в личный кабинет, чтобы продолжить.';
        header('Location: login.php');
        exit;
    }
}
function after_login() {
    $target = isset($_SESSION['lesson']) ? 'book.php?lesson='.(int)$_SESSION['lesson'] : 'cabinet.php';
    unset($_SESSION['lesson']);
    header('Location: '.$target);
    exit;
}
function flash() {
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}
