-- ============================================================
-- Студия маникюра XNAILS — База данных ИДЗ
-- ============================================================

CREATE TABLE IF NOT EXISTS `nail_categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `slug` VARCHAR(60) NOT NULL UNIQUE,
  `title` VARCHAR(120) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `nail_categories` (`slug`, `title`) VALUES
  ('manicure', 'Маникюр'),
  ('pedicure', 'Педикюр'),
  ('design', 'Дизайн ногтей'),
  ('care', 'Уход и SPA');

CREATE TABLE IF NOT EXISTS `nail_services` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `duration` INT UNSIGNED DEFAULT 60, -- длительность в минутах
  `image` VARCHAR(255) DEFAULT 'images/service-placeholder.jpg',
  `is_popular` TINYINT(1) DEFAULT 0,
  `is_new` TINYINT(1) DEFAULT 0,
  FOREIGN KEY (`category_id`) REFERENCES `nail_categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `nail_services` (`category_id`, `title`, `description`, `price`, `duration`, `image`, `is_popular`, `is_new`) VALUES
  (1, 'Классический маникюр', 'Обработка кутикулы, придание формы ногтям без покрытия.', 900.00, 45, 'images/services/classic-man.jpg', 0, 0),
  (1, 'Комбинированный маникюр + Гель-лак', 'Аппаратная и инструментальная обработка, выравнивание базой и покрытие в один тон.', 1900.00, 90, 'images/services/combo-man.jpg', 1, 0),
  (1, 'Наращивание ногтей (Гель/Акригель)', 'Моделирование ногтей любой длины и формы с последующим однотонным покрытием.', 2900.00, 150, 'images/services/ext-man.jpg', 0, 1),
  (2, 'Экспресс-педикюр', 'Обработка пальчиков ног без чистки стопы, покрытие лаком/гель-лаком.', 1600.00, 60, 'images/services/express-ped.jpg', 0, 0),
  (2, 'Полный Smart-педикюр', 'Комплексный педикюр с обработкой стопы дисками Smart и покрытием гель-лак.', 2500.00, 120, 'images/services/smart-ped.jpg', 1, 0),
  (3, 'Французский маникюр (Френч)', 'Классический или цветной френч-дизайн на все ногти.', 400.00, 30, 'images/services/french.jpg', 1, 0),
  (3, 'Художественная роспись (1 ноготь)', 'Сложный рисунок от руки, геометрия, абстракция или флористика.', 150.00, 15, 'images/services/art.jpg', 0, 0),
  (4, 'Парафинотерапия рук', 'Глубокое увлажнение и питание кожи теплым натуральным парафином. Идеально для зимы.', 500.00, 25, 'images/services/spa.jpg', 0, 0);

CREATE TABLE IF NOT EXISTS `nail_orders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `client_name` VARCHAR(150) NOT NULL,
  `client_phone` VARCHAR(30) NOT NULL,
  `client_email` VARCHAR(100) DEFAULT NULL,
  `visit_date` DATE DEFAULT NULL,
  `total_sum` DECIMAL(10,2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `nail_order_details` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT UNSIGNED NOT NULL,
  `service_id` INT UNSIGNED NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (`order_id`) REFERENCES `nail_orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`service_id`) REFERENCES `nail_services`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `nail_blogs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `excerpt` TEXT NOT NULL,
  `cover` VARCHAR(255) DEFAULT NULL,
  `posted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `nail_blogs` (`title`, `excerpt`, `cover`) VALUES
  ('Тренды маникюра: Лето 2026', 'В этом сезоне на пике популярности нежные пастельные оттенки, полупрозрачные текстуры и лаконичный металлический декор.', 'images/blog1.jpg'),
  ('Как продлить жизнь покрытию?', '5 простых и эффективных советов от наших ведущих мастеров, которые помогут сохранить гель-лак без сколов до 4 недель.', 'images/blog2.jpg');