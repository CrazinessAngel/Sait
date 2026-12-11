-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Дек 11 2026 г., 07:03
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `confectionery_portal`
--

-- --------------------------------------------------------

--
-- Структура таблицы `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Торты', 'Праздничные и повседневные торты'),
(2, 'Пирожные', 'Пирожные, эклеры, профитроли'),
(3, 'Печенье', 'Печенье, пряники, макарон'),
(4, 'Хлеб', 'Хлеб и хлебобулочные изделия'),
(5, 'Десерты', 'Муссы, желе, пудинги'),
(6, 'Ингредиенты', 'Сырьё для кондитеров'),
(7, 'Оборудование', 'Инвентарь и техника');

-- --------------------------------------------------------

--
-- Структура таблицы `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `sender_id` int(10) UNSIGNED NOT NULL,
  `receiver_id` int(10) UNSIGNED NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `sender_id`, `receiver_id`, `message`, `is_read`, `created_at`) VALUES
(1, 5, 2, 'Привет', 0, '2026-12-07 15:11:36'),
(2, 5, 10, 'Привет', 1, '2026-12-07 15:16:50'),
(3, 10, 5, 'Хай', 1, '2026-12-07 15:28:19'),
(4, 5, 2, 'Хай', 0, '2026-12-07 15:28:40'),
(5, 6, 5, '123', 1, '2026-12-07 16:44:02'),
(6, 5, 10, '1111', 0, '2026-12-10 15:09:48');

-- --------------------------------------------------------

--
-- Структура таблицы `clients`
--

CREATE TABLE `clients` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `address` varchar(500) DEFAULT NULL,
  `gender` enum('m','f') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `clients`
--

INSERT INTO `clients` (`id`, `user_id`, `full_name`, `address`, `gender`) VALUES
(1, 5, '12', '', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `client_base`
--

CREATE TABLE `client_base` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `confectioner_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `client_base`
--

INSERT INTO `client_base` (`id`, `client_id`, `confectioner_id`) VALUES
(2, 1, 3),
(1, 1, 4);

-- --------------------------------------------------------

--
-- Структура таблицы `confectioners`
--

CREATE TABLE `confectioners` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `orders_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `clients_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `graduate_status` enum('none','in_progress','graduated') NOT NULL DEFAULT 'none',
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `gender` enum('m','f') DEFAULT NULL,
  `instagram` varchar(255) DEFAULT NULL
) ;

--
-- Дамп данных таблицы `confectioners`
--

INSERT INTO `confectioners` (`id`, `user_id`, `full_name`, `description`, `region`, `rating`, `orders_count`, `clients_count`, `graduate_status`, `is_verified`, `gender`, `instagram`) VALUES
(1, 2, 'Анна Сладкоежкина', 'Специализируюсь на свадебных тортах и нежных муссовых десертах. Работаю только с натуральными ингредиентами.', 'Москва', 4.85, 12, 8, 'in_progress', 1, NULL, NULL),
(2, 3, 'Иван Кексов', 'Люблю классическую выпечку: круассаны, эклеры и домашний хлеб. Опыт работы 5 лет.', 'Санкт-Петербург', 4.60, 45, 20, 'none', 1, NULL, NULL),
(3, 4, 'Елена Пирожкова', 'Создаю уникальные пирожные на заказ. Работаю с мастикой и шоколадом.', 'Казань', 5.00, 3, 2, 'none', 0, NULL, NULL),
(4, 6, 'Иуда', 'Предал Христа', 'Рим', 5.00, 0, 0, 'none', 0, NULL, '');

-- --------------------------------------------------------

--
-- Структура таблицы `events`
--

CREATE TABLE `events` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `type` enum('master_class','contest','other') NOT NULL DEFAULT 'master_class',
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `events`
--

INSERT INTO `events` (`id`, `name`, `type`, `description`, `event_date`, `created_by`, `rating`) VALUES
(5, 'Основы работы с мастикой', 'master_class', 'Научимся лепить красивые цветы из мастики и делать ровные покрытия.', '2026-05-15', NULL, 0.00),
(6, 'Конкурс \"Лучший торт\"', 'contest', 'Ежегодный конкурс. Призы и продвижение на портале!', '2026-06-01', NULL, 0.00),
(7, 'Основы работы с мастикой', 'master_class', 'Научимся лепить красивые цветы из мастики и делать ровные покрытия.', '2026-05-15', 10, 0.00),
(8, 'Конкурс \"Лучший торт\"', 'contest', 'Ежегодный конкурс. Призы и продвижение на портале!', '2026-06-01', 10, 0.00);

-- --------------------------------------------------------

--
-- Структура таблицы `event_participants`
--

CREATE TABLE `event_participants` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `role` enum('participant','organizer','judge') NOT NULL DEFAULT 'participant'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `event_participants`
--

INSERT INTO `event_participants` (`id`, `event_id`, `user_id`, `role`) VALUES
(1, 6, 5, 'participant');

-- --------------------------------------------------------

--
-- Структура таблицы `event_reviews`
--

CREATE TABLE `event_reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Триггеры `event_reviews`
--
DELIMITER $$
CREATE TRIGGER `trg_event_reviews_ad` AFTER DELETE ON `event_reviews` FOR EACH ROW BEGIN
  UPDATE `events`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `event_reviews` WHERE `event_id` = OLD.`event_id`
     )
   WHERE `id` = OLD.`event_id`;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_event_reviews_ai` AFTER INSERT ON `event_reviews` FOR EACH ROW BEGIN
  UPDATE `events`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `event_reviews` WHERE `event_id` = NEW.`event_id`
     )
   WHERE `id` = NEW.`event_id`;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_event_reviews_au` AFTER UPDATE ON `event_reviews` FOR EACH ROW BEGIN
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
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Структура таблицы `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `confectioner_id` int(10) UNSIGNED NOT NULL,
  `order_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `total_sum` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('new','accepted','in_progress','done','cancelled') NOT NULL DEFAULT 'new'
) ;

--
-- Дамп данных таблицы `orders`
--

INSERT INTO `orders` (`id`, `client_id`, `confectioner_id`, `order_date`, `due_date`, `total_sum`, `status`) VALUES
(1, 1, 4, '2026-12-03', NULL, 246.00, 'done'),
(2, 1, 3, '2026-12-04', NULL, 1200.00, 'new'),
(3, 1, 4, '2026-12-06', NULL, 123.00, 'done'),
(4, 1, 4, '2026-12-10', NULL, 123.00, 'new');

-- --------------------------------------------------------

--
-- Структура таблицы `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 1, 6, 2, 123.00),
(2, 2, 5, 1, 1200.00),
(3, 3, 6, 1, 123.00),
(4, 4, 6, 1, 123.00);

--
-- Триггеры `order_items`
--
DELIMITER $$
CREATE TRIGGER `trg_order_items_ad` AFTER DELETE ON `order_items` FOR EACH ROW BEGIN
  UPDATE `orders`
     SET `total_sum` = (
       SELECT COALESCE(SUM(`quantity` * `price`), 0)
       FROM `order_items` WHERE `order_id` = OLD.`order_id`
     )
   WHERE `id` = OLD.`order_id`;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_order_items_ai` AFTER INSERT ON `order_items` FOR EACH ROW BEGIN
  UPDATE `orders`
     SET `total_sum` = (
       SELECT COALESCE(SUM(`quantity` * `price`), 0)
       FROM `order_items` WHERE `order_id` = NEW.`order_id`
     )
   WHERE `id` = NEW.`order_id`;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_order_items_au` AFTER UPDATE ON `order_items` FOR EACH ROW BEGIN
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
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `confectioner_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `weight` decimal(8,2) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `confectioner_id`, `category_id`, `name`, `description`, `price`, `weight`, `photo`, `is_published`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'Торт \"Красный бархат\"', 'Классический американский торт с нежным сливочным кремом. Идеален для праздника.', 3500.00, 1500.00, NULL, 1, '2026-12-01 13:15:07', '2026-12-01 13:15:07'),
(2, 1, 5, 'Муссовый десерт \"Манго-Маракуйя\"', 'Легкий тропический мусс с прослойкой из свежих фруктов.', 450.00, 150.00, NULL, 1, '2026-12-01 13:15:07', '2026-12-01 13:15:07'),
(3, 2, 2, 'Эклер с заварным кремом', 'Настоящий французский эклер по классическому рецепту.', 150.00, 75.00, NULL, 1, '2026-12-01 13:15:07', '2026-12-01 13:15:07'),
(4, 2, 4, 'Хлеб на закваске', 'Домашний ремесленный хлеб с хрустящей корочкой.', 250.00, 500.00, NULL, 1, '2026-12-01 13:15:07', '2026-12-01 13:15:07'),
(5, 3, 1, 'Бенто-торт \"Для двоих\"', 'Миниатюрный торт с индивидуальным дизайном.', 1200.00, 300.00, NULL, 1, '2026-12-01 13:15:07', '2026-12-01 13:15:07'),
(6, 4, 5, '123', '213', 123.00, 123.00, 'product_6b0e6c6cdfe96.png', 1, '2026-12-01 13:42:52', '2026-12-03 13:59:36'),
(8, 4, 7, '333', '', 33.00, 221.00, 'product_6b13c2b24675d.png', 1, '2026-12-05 14:52:18', '2026-12-05 14:52:45');

-- --------------------------------------------------------

--
-- Структура таблицы `product_photos`
--

CREATE TABLE `product_photos` (
  `id` int(10) UNSIGNED NOT NULL,
  `product_id` int(10) UNSIGNED NOT NULL,
  `file` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `promotion_contracts`
--

CREATE TABLE `promotion_contracts` (
  `id` int(10) UNSIGNED NOT NULL,
  `confectioner_id` int(10) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `status` enum('active','completed','terminated') NOT NULL DEFAULT 'active',
  `clients_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `orders_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `active_flag` tinyint(4) GENERATED ALWAYS AS (case when `status` = 'active' then 1 else NULL end) VIRTUAL
) ;

--
-- Дамп данных таблицы `promotion_contracts`
--

INSERT INTO `promotion_contracts` (`id`, `confectioner_id`, `start_date`, `end_date`, `status`, `clients_count`, `orders_count`, `rating`) VALUES
(1, 4, '2026-12-05', NULL, 'active', 0, 0, 5.00);

-- --------------------------------------------------------

--
-- Структура таблицы `regulations`
--

CREATE TABLE `regulations` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(100) DEFAULT NULL,
  `link` varchar(500) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `regulations`
--

INSERT INTO `regulations` (`id`, `title`, `type`, `link`, `description`) VALUES
(1, 'СанПиН 2.3/2.4.3590-20', 'СанПиН', 'https://docs.cntd.ru/document/566276366', 'Санитарные требования к общепиту'),
(2, 'ГОСТ 32122-2013', 'ГОСТ', 'https://docs.cntd.ru/document/1200107452', 'Требования к кондитерским изделиям');

-- --------------------------------------------------------

--
-- Структура таблицы `reviews`
--

CREATE TABLE `reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `client_id` int(10) UNSIGNED NOT NULL,
  `confectioner_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ;

--
-- Дамп данных таблицы `reviews`
--

INSERT INTO `reviews` (`id`, `order_id`, `client_id`, `confectioner_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 1, 4, 5, '1111111111', '2026-12-03 14:07:45');

--
-- Триггеры `reviews`
--
DELIMITER $$
CREATE TRIGGER `trg_reviews_ad` AFTER DELETE ON `reviews` FOR EACH ROW BEGIN
  UPDATE `confectioners`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `reviews` WHERE `confectioner_id` = OLD.`confectioner_id`
     )
   WHERE `id` = OLD.`confectioner_id`;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_reviews_ai` AFTER INSERT ON `reviews` FOR EACH ROW BEGIN
  UPDATE `confectioners`
     SET `rating` = (
       SELECT COALESCE(AVG(`rating`), 0)
       FROM `reviews` WHERE `confectioner_id` = NEW.`confectioner_id`
     )
   WHERE `id` = NEW.`confectioner_id`;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_reviews_au` AFTER UPDATE ON `reviews` FOR EACH ROW BEGIN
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
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_reviews_before_insert` BEFORE INSERT ON `reviews` FOR EACH ROW BEGIN
  DECLARE v_status VARCHAR(20);
  SELECT `status` INTO v_status FROM `orders` WHERE `id` = NEW.`order_id`;
  IF v_status <> 'done' THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'Отзыв можно оставить только для выполненного заказа';
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Структура таблицы `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `inn` varchar(12) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `region` varchar(100) DEFAULT NULL,
  `rating` decimal(3,2) NOT NULL DEFAULT 0.00,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `website` varchar(255) DEFAULT NULL
) ;

--
-- Дамп данных таблицы `suppliers`
--

INSERT INTO `suppliers` (`id`, `user_id`, `company_name`, `inn`, `address`, `region`, `rating`, `is_verified`, `website`) VALUES
(1, 11, '4', NULL, NULL, NULL, 4.25, 0, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `supplier_products`
--

CREATE TABLE `supplier_products` (
  `id` int(10) UNSIGNED NOT NULL,
  `supplier_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `photo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `supplier_products`
--

INSERT INTO `supplier_products` (`id`, `supplier_id`, `category_id`, `name`, `price`, `photo`, `description`) VALUES
(1, 1, 6, '123', 111.00, 'supplier_6b111861c0c23.png', '23232323');

-- --------------------------------------------------------

--
-- Структура таблицы `supplier_requests`
--

CREATE TABLE `supplier_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `confectioner_id` int(10) UNSIGNED DEFAULT NULL,
  `supplier_id` int(10) UNSIGNED NOT NULL,
  `request_date` date NOT NULL,
  `status` enum('new','processing','done','cancelled') NOT NULL DEFAULT 'new'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `supplier_requests`
--

INSERT INTO `supplier_requests` (`id`, `confectioner_id`, `supplier_id`, `request_date`, `status`) VALUES
(4, NULL, 1, '2026-12-04', 'done'),
(5, 4, 1, '2026-12-06', 'done'),
(6, 4, 1, '2026-12-06', 'done'),
(7, NULL, 1, '2026-12-06', 'new');

-- --------------------------------------------------------

--
-- Структура таблицы `supplier_request_items`
--

CREATE TABLE `supplier_request_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `request_id` int(10) UNSIGNED NOT NULL,
  `supplier_product_id` int(10) UNSIGNED NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `supplier_request_items`
--

INSERT INTO `supplier_request_items` (`id`, `request_id`, `supplier_product_id`, `quantity`, `price`) VALUES
(1, 4, 1, 1, 111.00),
(2, 5, 1, 1, 111.00),
(3, 6, 1, 1, 111.00),
(4, 7, 1, 1, 111.00);

-- --------------------------------------------------------

--
-- Структура таблицы `supplier_reviews`
--

CREATE TABLE `supplier_reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `supplier_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `supplier_reviews`
--

INSERT INTO `supplier_reviews` (`id`, `supplier_id`, `user_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1, 6, 5, 'Бред', '2026-12-06 17:26:14'),
(2, 1, 6, 5, 'Бред', '2026-12-06 17:27:15'),
(3, 1, 6, 5, '111', '2026-12-06 17:27:21'),
(4, 1, 5, 2, '123', '2026-12-06 17:31:40');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `login` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` enum('client','confectioner','supplier','admin') NOT NULL,
  `status` enum('active','pending','blocked') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `password_hash`, `email`, `phone`, `avatar`, `role`, `status`, `created_at`) VALUES
(2, 'anna_sweet', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1HlCS4bZJ18J8f3cC5e0o1R9Qk3VJ3a', 'anna@example.com', '+7 (999) 111-22-33', NULL, 'confectioner', 'active', '2026-12-01 13:15:07'),
(3, 'ivan_cake', '$2y$10$k.R4n4sYl.hI/R5z7c1O2uF2qZ8z4J1.5hI/R5z7c1O2uF2qZ8z4J', 'ivan@example.com', '+7 (999) 444-55-66', NULL, 'confectioner', 'active', '2026-12-01 13:15:07'),
(4, 'elena_pastry', '$2y$10$k.R4n4sYl.hI/R5z7c1O2uF2qZ8z4J1.5hI/R5z7c1O2uF2qZ8z4J', 'elena@example.com', '+7 (999) 777-88-99', NULL, 'confectioner', 'active', '2026-12-01 13:15:07'),
(5, '1', '$2y$10$5o4DbGZgLWpCZUQoUd.zqu2Ae0F5dMikyOHhNmVPQl7fr0w2ot/W.', '1@mail.ru', '12', '', 'client', 'active', '2026-12-01 13:35:40'),
(6, '2', '$2y$10$GcMyxyA5bQKZU4.JQwpbfuHOGRpXK.hig5mX7YZDDIFRhJLmIkVKK', '2@mail.ru', '', '', 'confectioner', 'active', '2026-12-01 13:42:33'),
(10, 'admin', '$2y$10$KzQg8Fm/1T43qdYoA6Z38.SnSactCbck00vff1NshMuX6jvZ5U.F.', 'admin@portal.local', NULL, NULL, 'admin', 'active', '2026-12-03 13:58:29'),
(11, '4', '$2y$10$RV3KmPPnIlsGAtAup2612.xOYUg9URPFJKrT4Yd4wt9H./3Brbovm', '3@mail.ru', NULL, NULL, 'supplier', 'active', '2026-12-03 14:09:24');

-- --------------------------------------------------------

--
-- Дублирующая структура для представления `v_client_base`
-- (См. Ниже фактическое представление)
--
CREATE TABLE `v_client_base` (
`client_base_id` int(10) unsigned
,`client_id` int(10) unsigned
,`confectioner_id` int(10) unsigned
,`client_name` varchar(255)
,`orders_count` bigint(21)
,`last_order_date` date
,`total_revenue` decimal(32,2)
);

-- --------------------------------------------------------

--
-- Структура для представления `v_client_base`
--
DROP TABLE IF EXISTS `v_client_base`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_client_base`  AS SELECT `cb`.`id` AS `client_base_id`, `cb`.`client_id` AS `client_id`, `cb`.`confectioner_id` AS `confectioner_id`, `c`.`full_name` AS `client_name`, count(case when `o`.`status` <> 'cancelled' then `o`.`id` end) AS `orders_count`, max(`o`.`order_date`) AS `last_order_date`, coalesce(sum(case when `o`.`status` = 'done' then `o`.`total_sum` end),0) AS `total_revenue` FROM ((`client_base` `cb` join `clients` `c` on(`c`.`id` = `cb`.`client_id`)) left join `orders` `o` on(`o`.`client_id` = `cb`.`client_id` and `o`.`confectioner_id` = `cb`.`confectioner_id`)) GROUP BY `cb`.`id`, `cb`.`client_id`, `cb`.`confectioner_id`, `c`.`full_name` ;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_categories_name` (`name`);

--
-- Индексы таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sender` (`sender_id`),
  ADD KEY `idx_receiver` (`receiver_id`),
  ADD KEY `idx_chat_time` (`created_at`);

--
-- Индексы таблицы `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_clients_user` (`user_id`);

--
-- Индексы таблицы `client_base`
--
ALTER TABLE `client_base`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_client_base_pair` (`client_id`,`confectioner_id`),
  ADD KEY `idx_client_base_confectioner` (`confectioner_id`);

--
-- Индексы таблицы `confectioners`
--
ALTER TABLE `confectioners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_confectioners_user` (`user_id`),
  ADD KEY `idx_confectioners_rating` (`rating`),
  ADD KEY `idx_confectioners_region` (`region`);

--
-- Индексы таблицы `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_events_date` (`event_date`),
  ADD KEY `idx_events_type` (`type`),
  ADD KEY `idx_events_created_by` (`created_by`);

--
-- Индексы таблицы `event_participants`
--
ALTER TABLE `event_participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_event_user` (`event_id`,`user_id`),
  ADD KEY `idx_event_participants_user` (`user_id`);

--
-- Индексы таблицы `event_reviews`
--
ALTER TABLE `event_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_event_review_user` (`event_id`,`user_id`),
  ADD KEY `fk_event_reviews_user` (`user_id`);

--
-- Индексы таблицы `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_orders_client` (`client_id`),
  ADD KEY `idx_orders_confectioner` (`confectioner_id`),
  ADD KEY `idx_orders_status` (`status`);

--
-- Индексы таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_items_order` (`order_id`),
  ADD KEY `idx_order_items_product` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_products_confectioner` (`confectioner_id`),
  ADD KEY `idx_products_category` (`category_id`),
  ADD KEY `idx_products_published` (`is_published`);

--
-- Индексы таблицы `product_photos`
--
ALTER TABLE `product_photos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_product_photos_product` (`product_id`,`sort_order`);

--
-- Индексы таблицы `promotion_contracts`
--
ALTER TABLE `promotion_contracts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_promotion_active` (`confectioner_id`,`active_flag`),
  ADD KEY `idx_promotion_confectioner` (`confectioner_id`);

--
-- Индексы таблицы `regulations`
--
ALTER TABLE `regulations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_regulations_type` (`type`);

--
-- Индексы таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_reviews_order` (`order_id`),
  ADD KEY `idx_reviews_confectioner` (`confectioner_id`),
  ADD KEY `fk_reviews_client` (`client_id`);

--
-- Индексы таблицы `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_suppliers_user` (`user_id`),
  ADD KEY `idx_suppliers_region` (`region`);

--
-- Индексы таблицы `supplier_products`
--
ALTER TABLE `supplier_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_supplier_products_supplier` (`supplier_id`),
  ADD KEY `idx_supplier_products_category` (`category_id`);

--
-- Индексы таблицы `supplier_requests`
--
ALTER TABLE `supplier_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_supplier_requests_confectioner` (`confectioner_id`),
  ADD KEY `idx_supplier_requests_supplier` (`supplier_id`);

--
-- Индексы таблицы `supplier_request_items`
--
ALTER TABLE `supplier_request_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sri_request` (`request_id`),
  ADD KEY `idx_sri_product` (`supplier_product_id`);

--
-- Индексы таблицы `supplier_reviews`
--
ALTER TABLE `supplier_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_supplier_reviews_supplier` (`supplier_id`),
  ADD KEY `fk_supplier_reviews_user` (`user_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_login` (`login`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role_status` (`role`,`status`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `clients`
--
ALTER TABLE `clients`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `client_base`
--
ALTER TABLE `client_base`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `confectioners`
--
ALTER TABLE `confectioners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `events`
--
ALTER TABLE `events`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `event_participants`
--
ALTER TABLE `event_participants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `event_reviews`
--
ALTER TABLE `event_reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `product_photos`
--
ALTER TABLE `product_photos`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `promotion_contracts`
--
ALTER TABLE `promotion_contracts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `regulations`
--
ALTER TABLE `regulations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `supplier_products`
--
ALTER TABLE `supplier_products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `supplier_requests`
--
ALTER TABLE `supplier_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT для таблицы `supplier_request_items`
--
ALTER TABLE `supplier_request_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `supplier_reviews`
--
ALTER TABLE `supplier_reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `fk_clients_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `client_base`
--
ALTER TABLE `client_base`
  ADD CONSTRAINT `fk_client_base_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_client_base_confectioner` FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `confectioners`
--
ALTER TABLE `confectioners`
  ADD CONSTRAINT `fk_confectioners_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `fk_events_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `event_participants`
--
ALTER TABLE `event_participants`
  ADD CONSTRAINT `fk_event_participants_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_event_participants_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `event_reviews`
--
ALTER TABLE `event_reviews`
  ADD CONSTRAINT `fk_event_reviews_event` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_event_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_confectioner` FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners` (`id`) ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_products_confectioner` FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `product_photos`
--
ALTER TABLE `product_photos`
  ADD CONSTRAINT `fk_product_photos_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `promotion_contracts`
--
ALTER TABLE `promotion_contracts`
  ADD CONSTRAINT `fk_promotion_confectioner` FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_confectioner` FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `suppliers`
--
ALTER TABLE `suppliers`
  ADD CONSTRAINT `fk_suppliers_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `supplier_products`
--
ALTER TABLE `supplier_products`
  ADD CONSTRAINT `fk_supplier_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_supplier_products_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `supplier_requests`
--
ALTER TABLE `supplier_requests`
  ADD CONSTRAINT `fk_supplier_requests_confectioner` FOREIGN KEY (`confectioner_id`) REFERENCES `confectioners` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_supplier_requests_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `supplier_request_items`
--
ALTER TABLE `supplier_request_items`
  ADD CONSTRAINT `fk_sri_product` FOREIGN KEY (`supplier_product_id`) REFERENCES `supplier_products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sri_request` FOREIGN KEY (`request_id`) REFERENCES `supplier_requests` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `supplier_reviews`
--
ALTER TABLE `supplier_reviews`
  ADD CONSTRAINT `fk_supplier_reviews_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_supplier_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
