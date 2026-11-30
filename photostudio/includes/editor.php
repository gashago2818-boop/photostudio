<?php
function save_content($role) {
    $id = filter_var(post('id'), FILTER_VALIDATE_INT);
    if ($id === false || $id < 0) return 'Некорректный идентификатор.';
    $action = post('action');
    if ($action === 'role') {
        if ($role !== 'admin') reject(403,'Изменять права может администратор.');
        if (!in_array(post('role'), ['member','editor'], true)) return 'Недопустимая роль.';
        $query = db()->prepare("UPDATE users SET role=? WHERE id=? AND role<>'admin'");
        $query->execute([post('role'), $id]);
    } elseif ($action === 'material') {
        $title = trim(post('title'));
        $body = trim(post('body'));
        if (!in_array(post('kind'), ['news','contacts'], true) || !$title || !$body ||
            mb_strlen($title)>100 || strlen($body)>65535) return 'Проверьте заголовок и текст материала.';
        $params = [post('kind'),$title,$body];
        $sql = 'INSERT INTO materials(kind,title,body) VALUES(?,?,?)';
        if ($id) {
            $sql = 'UPDATE materials SET kind=?,title=?,body=? WHERE id=?';
            $params[] = $id;
        }
        db()->prepare($sql)->execute($params);
    } elseif ($action === 'section') {
        $description = trim(post('description'));
        if ($description === '' || mb_strlen($description)>255) return 'Описание должно содержать от 1 до 255 символов.';
        db()->prepare('UPDATE services SET description=? WHERE id=? AND listed=1')->execute([$description,$id]);
    } elseif ($action === 'lesson') {
        $time = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',post('starts'));
        if (!$time || $time->format('Y-m-d\TH:i') !== post('starts') || $time <= new DateTimeImmutable()) return 'Выберите будущее время.';
        $section = filter_var(post('section'), FILTER_VALIDATE_INT);
        if (!in_array($section,array_column(studio_services(),'id'))) return 'Выберите услугу.';
        db()->beginTransaction();
        try {
            if ($id) {
                $query = db()->prepare('SELECT starts_at FROM lessons WHERE id=? FOR UPDATE');
                $query->execute([$id]);
                $old = $query->fetchColumn();
                $busy = db()->prepare('SELECT id FROM bookings WHERE shoot_date=DATE(?) AND shoot_time=TIME(?) AND active=1 FOR UPDATE');
                $busy->execute([$old,$old]);
                if (!$old || $busy->fetchColumn()) {
                    db()->rollBack();
                    return 'Съёмка отсутствует или на неё уже записались.';
                }
                db()->prepare('UPDATE lessons SET service_id=?, starts_at=? WHERE id=?')->execute([$section,$time->format('Y-m-d H:i:s'),$id]);
            } else {
                db()->prepare('INSERT INTO lessons(service_id,starts_at) VALUES(?,?)')->execute([$section,$time->format('Y-m-d H:i:s')]);
            }
            db()->commit();
        } catch (Throwable $error) {
            db()->rollBack();
            if ($error instanceof PDOException && ($error->errorInfo[1] ?? 0) == 1062) return 'В это время уже есть съёмка.';
            throw $error;
        }
    } else {
        return 'Неизвестная операция.';
    }
    return '';
}
