-- ─────────────────────────────────────────────────────────────────────────────
--  ROCK GYM — MySQL schema
--  Import via phpMyAdmin (cPanel) or:  mysql -u USER -p DBNAME < schema.sql
--  Only needed when includes/config.php has  'storage' => 'mysql'.
-- ─────────────────────────────────────────────────────────────────────────────

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS bookings (
    id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    ref           VARCHAR(24)  NOT NULL,
    name          VARCHAR(120) NOT NULL,
    phone         VARCHAR(20)  NOT NULL,
    email         VARCHAR(160) DEFAULT NULL,
    plan          ENUM('daily','weekly','monthly') NOT NULL,
    goal          VARCHAR(60)  DEFAULT NULL,
    level         ENUM('Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'Beginner',
    wants_trainer TINYINT(1)   NOT NULL DEFAULT 0,
    date          DATE         NOT NULL,
    slot          VARCHAR(60)  NOT NULL,
    status        VARCHAR(20)  NOT NULL DEFAULT 'new',
    created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ref (ref),
    KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
    id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    ref        VARCHAR(24)  NOT NULL,
    name       VARCHAR(120) NOT NULL,
    phone      VARCHAR(20)  NOT NULL,
    email      VARCHAR(160) DEFAULT NULL,
    goal       VARCHAR(60)  DEFAULT NULL,
    message    TEXT         NOT NULL,
    status     VARCHAR(20)  NOT NULL DEFAULT 'new',
    created_at DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ref (ref),
    KEY idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
