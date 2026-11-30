<?php
return [
    'dsn' => getenv('PHOTO_DSN') ?: 'mysql:host=localhost;dbname=photostudio;charset=utf8mb4',
    'user' => getenv('PHOTO_DB_USER') ?: '',
    'pass' => getenv('PHOTO_DB_PASSWORD') ?: '',
];
