-- Apply once to the original database, after the duplicate check in README.
ALTER TABLE users ADD role ENUM('member','editor','admin') NOT NULL DEFAULT 'member';
ALTER TABLE bookings ADD active TINYINT GENERATED ALWAYS AS
  (CASE WHEN status='cancelled' THEN NULL ELSE 1 END) STORED,
  ADD UNIQUE KEY uq_active_time (shoot_date, shoot_time, active);
ALTER TABLE services ADD listed BOOLEAN NOT NULL DEFAULT TRUE;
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
INSERT INTO lessons(service_id,starts_at)
 SELECT s.id, TIMESTAMP(DATE_ADD(UTC_DATE(),INTERVAL d.n DAY), t.start_time)
 FROM services s JOIN (
   SELECT 1 id, '10:00' start_time UNION ALL SELECT 2,'14:00' UNION ALL SELECT 3,'16:00'
   UNION ALL SELECT 4,'18:00' UNION ALL SELECT 5,'12:30'
 ) t ON t.id=s.id
 CROSS JOIN (SELECT 1 n UNION ALL SELECT 2 UNION ALL SELECT 3 UNION ALL SELECT 4 UNION ALL SELECT 5 UNION ALL SELECT 6 UNION ALL SELECT 7) d;
INSERT INTO materials(kind,title,body) VALUES
('news','Открыта запись на фотосессии','Выберите вид съёмки и удобное время в расписании студии.'),
('contacts','Как нас найти','г. Тюмень, ул. Примерная, 1. Ежедневно с 10:00 до 20:00. Телефон +7 (3452) 00-00-00.');
