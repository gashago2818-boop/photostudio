<?php
function studio_services() {
    return db()->query('SELECT *, description AS `desc` FROM services WHERE listed = 1 ORDER BY name')->fetchAll();
}
function upcoming_shoots($section = '', $weekday = '') {
    $sql = "SELECT l.id, l.starts_at, s.name, s.hall, s.price, s.duration, b.id IS NULL AS free
            FROM lessons l JOIN services s ON s.id=l.service_id
            LEFT JOIN bookings b ON b.shoot_date=DATE(l.starts_at) AND b.shoot_time=TIME(l.starts_at) AND b.active=1
            WHERE l.starts_at > ? AND s.listed=1";
    $params = [date('Y-m-d H:i:s')];
    if ($section !== '') {
        $sql .= ' AND s.id=?';
        $params[] = $section;
    }
    if ($weekday !== '') {
        $sql .= ' AND WEEKDAY(l.starts_at)+1=?';
        $params[] = $weekday;
    }
    $query = db()->prepare($sql . ' ORDER BY l.starts_at');
    $query->execute($params);
    return $query->fetchAll();
}
