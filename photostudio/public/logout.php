<?php
require dirname(__DIR__) . '/includes/init.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    reject(405, 'Для выхода используйте кнопку в меню.');
}
$_SESSION = [];
session_destroy();
header('Location: index.php');
