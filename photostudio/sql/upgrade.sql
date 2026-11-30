-- Apply once to the original database, after the duplicate check in README.
ALTER TABLE users ADD role ENUM('member','editor','admin') NOT NULL DEFAULT 'member';
ALTER TABLE bookings ADD active TINYINT GENERATED ALWAYS AS
  (CASE WHEN status='cancelled' THEN NULL ELSE 1 END) STORED,
  ADD UNIQUE KEY uq_active_time (shoot_date, shoot_time, active);
ALTER TABLE services ADD listed BOOLEAN NOT NULL DEFAULT TRUE;
UPDATE services SET listed=FALSE;
CREATE TABLE lessons (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  service_id INT UNSIGNED NOT NULL,
  starts_at DATETIME NOT NULL UNIQUE,
  FOREIGN KEY (service_id) REFERENCES services(id)
) ENGINE=InnoDB;
CREATE TABLE materials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kind ENUM('news','contacts') NOT NULL,
  title VARCHAR(100) NOT NULL,
  body TEXT NOT NULL
) ENGINE=InnoDB;
CREATE TABLE traffic (
  day DATE PRIMARY KEY, views BIGINT UNSIGNED NOT NULL, visits BIGINT UNSIGNED NOT NULL
) ENGINE=InnoDB;
INSERT INTO services(name,hall,duration,price,description) VALUES
('Йога','Малый зал',60,450,'Дыхательные упражнения и мягкая растяжка.'),
('Бадминтон','Игровой зал',60,500,'Перемещения по корту и техника подачи.'),
('Силовая подготовка','Тренажёрный зал',45,600,'Работа со свободными весами под руководством тренера.');
INSERT INTO lessons(service_id,starts_at)
 SELECT s.id, TIMESTAMP(DATE_ADD(UTC_DATE(),INTERVAL d.n DAY),
 CASE s.name WHEN 'Йога' THEN '10:00' WHEN 'Бадминтон' THEN '12:30' ELSE '18:00' END)
 FROM services s CROSS JOIN (SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7) d
 WHERE s.listed;
INSERT INTO materials(kind,title,body) VALUES
('news','Открыта запись на тренировки','Выберите секцию и удобное занятие в расписании. Инвентарь для первого занятия выдаёт тренер.'),
('contacts','Как нас найти','г. Тюмень, ул. Примерная, 1. Ежедневно с 10:00 до 20:00. Телефон +7 (3452) 00-00-00.');
