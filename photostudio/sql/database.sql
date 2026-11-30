-- Run the mysql client from photostudio/sql in a new, empty database.
-- Пользователи сайта
CREATE TABLE users (
    id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL,
    phone         VARCHAR(20)  NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

-- Секции
CREATE TABLE services (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name        VARCHAR(100) NOT NULL,
    hall        VARCHAR(50)  NOT NULL,
    duration    SMALLINT UNSIGNED NOT NULL COMMENT 'минуты',
    price       INT UNSIGNED NOT NULL COMMENT 'рубли',
    description VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB;

-- Заявки на занятие: каждая связана с пользователем и услугой
CREATE TABLE bookings (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id    INT UNSIGNED NOT NULL,
    service_id INT UNSIGNED NOT NULL,
    shoot_date DATE NOT NULL,
    shoot_time TIME NOT NULL,
    comment    VARCHAR(255) NULL,
    status     VARCHAR(20) NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_bookings_slot (shoot_date, shoot_time),
    CONSTRAINT fk_bookings_user    FOREIGN KEY (user_id)    REFERENCES users (id)    ON DELETE CASCADE,
    CONSTRAINT fk_bookings_service FOREIGN KEY (service_id) REFERENCES services (id)
) ENGINE=InnoDB;

SOURCE upgrade.sql;
