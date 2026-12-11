-- =========================================================
-- Комьюнити-портал для начинающих кондитеров — v3 (финал)
-- MySQL 8.0+ / MariaDB 10.3+
-- Все временные метки — UTC.
-- =========================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `confectionery_portal`
  DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `confectionery_portal`;

-- ---------------------------------------------------------
-- 1. USERS
-- ---------------------------------------------------------
CREATE TABLE `users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `login`         VARCHAR(50)  NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `email`         VARCHAR(255) NOT NULL,
  `phone`         VARCHAR(30)  DEFAULT NULL,
  `role`          ENUM('client','confectioner','supplier','admin') NOT NULL,
  `status`        ENUM('active','pending','blocked') NOT NULL DEFAULT 'pending',
  `created_at`    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_login` (`login`),
  UNIQUE KEY `uq_users_email` (`email`),
  KEY `idx_users_role_status` (`role`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 2. CLIENTS
-- ---------------------------------------------------------
CREATE TABLE `clients` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    INT UNSIGNED NOT NULL,
  `full_name`  VARCHAR(255) NOT NULL,
  `address`    VARCHAR(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_clients_user` (`user_id`),
  CONSTRAINT `fk_clients_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 3. CONFECTIONERS
-- ---------------------------------------------------------
CREATE TABLE `confectioners` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`         INT UNSIGNED NOT NULL,
  `full_name`       VARCHAR(255) NOT NULL,
  `description`     TEXT DEFAULT NULL,
  `region`          VARCHAR(100) DEFAULT NULL,
  `rating`          DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `orders_count`    INT UNSIGNED NOT NULL DEFAULT 0,
  `clients_count`   INT UNSIGNED NOT NULL DEFAULT 0,
  `graduate_status` ENUM('none','in_progress','graduated') NOT NULL DEFAULT 'none',
  `is_verified`     TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_confectioners_user` (`user_id`),
  KEY `idx_confectioners_rating` (`rating`),
  KEY `idx_confectioners_region` (`region`),
  CONSTRAINT `fk_confectioners_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_confectioners_rating`
    CHECK (`rating` BETWEEN 0 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 4. SUPPLIERS
-- ---------------------------------------------------------
CREATE TABLE `suppliers` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`      INT UNSIGNED NOT NULL,
  `company_name` VARCHAR(255) NOT NULL,
  `inn`          VARCHAR(12) DEFAULT NULL,
  `address`      VARCHAR(500) DEFAULT NULL,
  `region`       VARCHAR(100) DEFAULT NULL,
  `rating`       DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `is_verified`  TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_suppliers_user` (`user_id`),
  KEY `idx_suppliers_region` (`region`),
  CONSTRAINT `fk_suppliers_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_suppliers_rating`
    CHECK (`rating` BETWEEN 0 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 5. CATEGORIES
-- ---------------------------------------------------------
CREATE TABLE `categories` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 6. PRODUCTS
-- ---------------------------------------------------------
CREATE TABLE `products` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `confectioner_id` INT UNSIGNED NOT NULL,
  `category_id`     INT UNSIGNED NOT NULL,
  `name`            VARCHAR(255) NOT NULL,
  `description`     TEXT DEFAULT NULL,
  `price`           DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `weight`          DECIMAL(8,2) DEFAULT NULL,
  `photo`           VARCHAR(255) DEFAULT NULL,
  `is_published`    TINYINT(1) NOT NULL DEFAULT 0,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
                    ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_products_confectioner` (`confectioner_id`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_published` (`is_published`),
  CONSTRAINT `fk_products_confectioner`
    FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 6b. PRODUCT_PHOTOS
-- ---------------------------------------------------------
CREATE TABLE `product_photos` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` INT UNSIGNED NOT NULL,
  `file`       VARCHAR(255) NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_product_photos_product` (`product_id`,`sort_order`),
  CONSTRAINT `fk_product_photos_product`
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 7. ORDERS
-- ---------------------------------------------------------
CREATE TABLE `orders` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id`       INT UNSIGNED NOT NULL,
  `confectioner_id` INT UNSIGNED NOT NULL,
  `order_date`      DATE NOT NULL,
  `due_date`        DATE DEFAULT NULL,
  `total_sum`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status`          ENUM('new','accepted','in_progress','done','cancelled')
                    NOT NULL DEFAULT 'new',
  PRIMARY KEY (`id`),
  KEY `idx_orders_client` (`client_id`),
  KEY `idx_orders_confectioner` (`confectioner_id`),
  KEY `idx_orders_status` (`status`),
  CONSTRAINT `fk_orders_client`
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_orders_confectioner`
    FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `chk_orders_due`
    CHECK (`due_date` IS NULL OR `due_date` >= `order_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 8. ORDER_ITEMS
-- ---------------------------------------------------------
CREATE TABLE `order_items` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`   INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `quantity`   INT UNSIGNED NOT NULL DEFAULT 1,
  `price`      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_items_product`
    FOREIGN KEY (`product_id`) REFERENCES `products`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 9. REVIEWS
-- ---------------------------------------------------------
CREATE TABLE `reviews` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`        INT UNSIGNED NOT NULL,
  `client_id`       INT UNSIGNED NOT NULL,
  `confectioner_id` INT UNSIGNED NOT NULL,
  `rating`          TINYINT UNSIGNED NOT NULL,
  `comment`         TEXT DEFAULT NULL,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_reviews_order` (`order_id`),
  KEY `idx_reviews_confectioner` (`confectioner_id`),
  CONSTRAINT `fk_reviews_order`
    FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_client`
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_reviews_confectioner`
    FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_reviews_rating`
    CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 10. CLIENT_BASE (связь, без агрегатов)
-- ---------------------------------------------------------
CREATE TABLE `client_base` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `client_id`       INT UNSIGNED NOT NULL,
  `confectioner_id` INT UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_client_base_pair` (`client_id`,`confectioner_id`),
  KEY `idx_client_base_confectioner` (`confectioner_id`),
  CONSTRAINT `fk_client_base_client`
    FOREIGN KEY (`client_id`) REFERENCES `clients`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_client_base_confectioner`
    FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 11. SUPPLIER_PRODUCTS
-- ---------------------------------------------------------
CREATE TABLE `supplier_products` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `supplier_id` INT UNSIGNED NOT NULL,
  `category_id` INT UNSIGNED DEFAULT NULL,
  `name`        VARCHAR(255) NOT NULL,
  `price`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `description` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_supplier_products_supplier` (`supplier_id`),
  KEY `idx_supplier_products_category` (`category_id`),
  CONSTRAINT `fk_supplier_products_supplier`
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_supplier_products_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 12. SUPPLIER_REQUESTS
-- ---------------------------------------------------------
CREATE TABLE `supplier_requests` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `confectioner_id` INT UNSIGNED NOT NULL,
  `supplier_id`     INT UNSIGNED NOT NULL,
  `request_date`    DATE NOT NULL,
  `status`          ENUM('new','processing','done','cancelled')
                    NOT NULL DEFAULT 'new',
  PRIMARY KEY (`id`),
  KEY `idx_supplier_requests_confectioner` (`confectioner_id`),
  KEY `idx_supplier_requests_supplier` (`supplier_id`),
  CONSTRAINT `fk_supplier_requests_confectioner`
    FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_supplier_requests_supplier`
    FOREIGN KEY (`supplier_id`) REFERENCES `suppliers`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 12b. SUPPLIER_REQUEST_ITEMS
-- ---------------------------------------------------------
CREATE TABLE `supplier_request_items` (
  `id`                  INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `request_id`          INT UNSIGNED NOT NULL,
  `supplier_product_id` INT UNSIGNED NOT NULL,
  `quantity`            INT UNSIGNED NOT NULL DEFAULT 1,
  `price`               DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_sri_request` (`request_id`),
  KEY `idx_sri_product` (`supplier_product_id`),
  CONSTRAINT `fk_sri_request`
    FOREIGN KEY (`request_id`) REFERENCES `supplier_requests`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_sri_product`
    FOREIGN KEY (`supplier_product_id`) REFERENCES `supplier_products`(`id`)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 13. PROMOTION_CONTRACTS
-- ---------------------------------------------------------
CREATE TABLE `promotion_contracts` (
  `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `confectioner_id` INT UNSIGNED NOT NULL,
  `start_date`      DATE NOT NULL,
  `end_date`        DATE DEFAULT NULL,
  `status`          ENUM('active','completed','terminated')
                    NOT NULL DEFAULT 'active',
  `clients_count`   INT UNSIGNED NOT NULL DEFAULT 0,
  `orders_count`    INT UNSIGNED NOT NULL DEFAULT 0,
  `rating`          DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  `active_flag`     TINYINT AS (CASE WHEN `status`='active' THEN 1 ELSE NULL END) VIRTUAL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_promotion_active` (`confectioner_id`, `active_flag`),
  KEY `idx_promotion_confectioner` (`confectioner_id`),
  CONSTRAINT `fk_promotion_confectioner`
    FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_promotion_rating`
    CHECK (`rating` BETWEEN 0 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 14. EVENTS
-- ---------------------------------------------------------
CREATE TABLE `events` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        VARCHAR(255) NOT NULL,
  `type`        ENUM('master_class','contest','other') NOT NULL DEFAULT 'master_class',
  `description` TEXT DEFAULT NULL,
  `event_date`  DATE NOT NULL,
  `created_by`  INT UNSIGNED DEFAULT NULL,
  `rating`      DECIMAL(3,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_events_date` (`event_date`),
  KEY `idx_events_type` (`type`),
  KEY `idx_events_created_by` (`created_by`),
  CONSTRAINT `fk_events_created_by`
    FOREIGN KEY (`created_by`) REFERENCES `users`(`id`)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 15. EVENT_PARTICIPANTS
-- ---------------------------------------------------------
CREATE TABLE `event_participants` (
  `id`       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id` INT UNSIGNED NOT NULL,
  `user_id`  INT UNSIGNED NOT NULL,
  `role`     ENUM('participant','organizer','judge') NOT NULL DEFAULT 'participant',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_event_user` (`event_id`,`user_id`),
  KEY `idx_event_participants_user` (`user_id`),
  CONSTRAINT `fk_event_participants_event`
    FOREIGN KEY (`event_id`) REFERENCES `events`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_event_participants_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 16. EVENT_REVIEWS
-- ---------------------------------------------------------
CREATE TABLE `event_reviews` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `event_id`   INT UNSIGNED NOT NULL,
  `user_id`    INT UNSIGNED NOT NULL,
  `rating`     TINYINT UNSIGNED NOT NULL,
  `comment`    TEXT DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_event_review_user` (`event_id`,`user_id`),
  CONSTRAINT `fk_event_reviews_event`
    FOREIGN KEY (`event_id`) REFERENCES `events`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_event_reviews_user`
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_event_reviews_rating`
    CHECK (`rating` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- 17. REGULATIONS
-- ---------------------------------------------------------
CREATE TABLE `regulations` (
  `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       VARCHAR(255) NOT NULL,
  `type`        VARCHAR(100) DEFAULT NULL,
  `link`        VARCHAR(500) DEFAULT NULL,
  `description` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_regulations_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- VIEW: клиентская база с агрегатами (без отменённых)
-- =========================================================
CREATE OR REPLACE VIEW `v_client_base` AS
SELECT
  cb.`id`              AS client_base_id,
  cb.`client_id`,
  cb.`confectioner_id`,
  c.`full_name`        AS client_name,
  COUNT(CASE WHEN o.`status` <> 'cancelled' THEN o.`id` END) AS orders_count,
  MAX(o.`order_date`)  AS last_order_date,
  COALESCE(SUM(CASE WHEN o.`status` = 'done' THEN o.`total_sum` END), 0) AS total_revenue
FROM `client_base` cb
JOIN `clients` c ON c.`id` = cb.`client_id`
LEFT JOIN `orders` o
  ON o.`client_id` = cb.`client_id`
 AND o.`confectioner_id` = cb.`confectioner_id`
GROUP BY cb.`id`, cb.`client_id`, cb.`confectioner_id`, c.`full_name`;

-- =========================================================
-- TRIGGERS
-- =========================================================
DELIMITER $$

-- --- orders.total_sum пересчёт ---
CREATE TRIGGER `trg_order_items_ai`
AFTER INSERT ON `order_items`
FOR EACH ROW
BEGIN
  UPDATE `orders`
     SET `total_sum` = (
       SELECT COALESCE(SUM(`quantity` * `price`), 0)
       FROM `order_items` WHERE `order_id` = NEW.`order_id`
     )
   WHERE `id` = NEW.`order_id`;
END$$

CREATE TRIGGER `trg_order_items_au`
AFTER UPDATE ON `order_items`
FOR EACH ROW
BEGIN
  UPDATE `orders`
     SET `total_sum` = (
       SELECT COALESCE(SUM(`quantity` * `price`), 0)
       FROM `order_items` WHERE `order_id` = NEW.`order_id`
     )
   WHERE `id` = NEW.`order_id`;
  IF OLD.`order_id` <> NEW.`order_id` THEN
    UPDATE `orders`
       SET `total_sum` = (
         SELECT COALESCE(SUM(`quantity` * `price`), 0)
         FROM `order_items` WHERE `order_id` = OLD.`order_id`
       )
     WHERE `id` = OLD.`order_id`;
  END IF;
END$$

CREATE TRIGGER `trg_order_items_ad`
AFTER DELETE ON `order_items`
FOR EACH ROW
BEGIN
  UPDATE `orders`
     SET `total_sum` = (
       SELECT COALESCE(SUM(`quantity` * `price`), 0)
       FROM `order_items` WHERE `order_id` = OLD.`order_id`
     )
   WHERE `id` = OLD.`order_id`;
END$$

-- --- confectioners.rating пересчёт из reviews ---
CREATE TRIGGER `trg_reviews_ai`
AFTER INSERT ON `reviews`
FOR EACH ROW
BEGIN
  UPDATE `confectioners`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `reviews` WHERE `confectioner_id` = NEW.`confectioner_id`
     )
   WHERE `id` = NEW.`confectioner_id`;
END$$

CREATE TRIGGER `trg_reviews_au`
AFTER UPDATE ON `reviews`
FOR EACH ROW
BEGIN
  UPDATE `confectioners`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `reviews` WHERE `confectioner_id` = NEW.`confectioner_id`
     )
   WHERE `id` = NEW.`confectioner_id`;
  IF OLD.`confectioner_id` <> NEW.`confectioner_id` THEN
    UPDATE `confectioners`
       SET `rating` = (
         SELECT COALESCE(AVG(`rating`), 0)
         FROM `reviews` WHERE `confectioner_id` = OLD.`confectioner_id`
       )
     WHERE `id` = OLD.`confectioner_id`;
  END IF;
END$$

CREATE TRIGGER `trg_reviews_ad`
AFTER DELETE ON `reviews`
FOR EACH ROW
BEGIN
  UPDATE `confectioners`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `reviews` WHERE `confectioner_id` = OLD.`confectioner_id`
     )
   WHERE `id` = OLD.`confectioner_id`;
END$$

-- --- проверка: отзыв только к done-заказу ---
CREATE TRIGGER `trg_reviews_before_insert`
BEFORE INSERT ON `reviews`
FOR EACH ROW
BEGIN
  DECLARE v_status VARCHAR(20);
  SELECT `status` INTO v_status FROM `orders` WHERE `id` = NEW.`order_id`;
  IF v_status <> 'done' THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Отзыв можно оставить только для выполненного заказа';
  END IF;
END$$

-- --- events.rating пересчёт из event_reviews ---
CREATE TRIGGER `trg_event_reviews_ai`
AFTER INSERT ON `event_reviews`
FOR EACH ROW
BEGIN
  UPDATE `events`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `event_reviews` WHERE `event_id` = NEW.`event_id`
     )
   WHERE `id` = NEW.`event_id`;
END$$

CREATE TRIGGER `trg_event_reviews_au`
AFTER UPDATE ON `event_reviews`
FOR EACH ROW
BEGIN
  UPDATE `events`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `event_reviews` WHERE `event_id` = NEW.`event_id`
     )
   WHERE `id` = NEW.`event_id`;
  IF OLD.`event_id` <> NEW.`event_id` THEN
    UPDATE `events`
       SET `rating` = (
         SELECT COALESCE(AVG(`rating`), 0)
         FROM `event_reviews` WHERE `event_id` = OLD.`event_id`
       )
     WHERE `id` = OLD.`event_id`;
  END IF;
END$$

CREATE TRIGGER `trg_event_reviews_ad`
AFTER DELETE ON `event_reviews`
FOR EACH ROW
BEGIN
  UPDATE `events`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `event_reviews` WHERE `event_id` = OLD.`event_id`
     )
   WHERE `id` = OLD.`event_id`;
END$$

DELIMITER ;

-- =========================================================
-- SEED
-- =========================================================
START TRANSACTION;

-- ВАЖНО: сгенерируйте реальный хэш:
--   php -r "echo password_hash('admin12345', PASSWORD_DEFAULT), PHP_EOL;"
INSERT INTO `users` (`login`,`password_hash`,`email`,`phone`,`role`,`status`)
VALUES ('admin',
        'REPLACE_WITH_REAL_BCRYPT_HASH',
        'admin@portal.local', NULL, 'admin', 'active');

INSERT INTO `categories` (`name`,`description`) VALUES
('Торты',        'Праздничные и повседневные торты'),
('Пирожные',     'Пирожные, эклеры, профитроли'),
('Печенье',      'Печенье, пряники, макарон'),
('Хлеб',         'Хлеб и хлебобулочные изделия'),
('Десерты',      'Муссы, желе, пудинги'),
('Ингредиенты',  'Сырьё для кондитеров'),
('Оборудование', 'Инвентарь и техника');

INSERT INTO `regulations` (`title`,`type`,`link`,`description`) VALUES
('СанПиН 2.3/2.4.3590-20', 'СанПиН', 'https://docs.cntd.ru/document/566276366', 'Санитарные требования к общепиту'),
('ГОСТ 32122-2013',        'ГОСТ',   'https://docs.cntd.ru/document/1200107452', 'Требования к кондитерским изделиям');

COMMIT;