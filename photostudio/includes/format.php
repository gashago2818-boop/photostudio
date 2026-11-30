<?php
function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function format_date($date) {
    $days = ['воскресенье','понедельник','вторник','среда','четверг','пятница','суббота'];
    $timestamp = strtotime($date);
    return date('d.m.Y', $timestamp) . ', ' . $days[date('w', $timestamp)];
}
function money($n) { return number_format($n, 0, '', ' ') . ' ₽'; }
