-- ============================================
-- SQL для создания таблиц базы данных Valery ballet CMS
-- Выполните это в phpMyAdmin на InfinityFree
-- ============================================

-- Таблица настроек сайта (герой, контакты, общие настройки)
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `setting_value_en` TEXT DEFAULT NULL,
  `setting_type` ENUM('text', 'textarea', 'url', 'number') DEFAULT 'text',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица тарифов (цены)
CREATE TABLE IF NOT EXISTS `pricing_tiers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `name_en` VARCHAR(100) DEFAULT NULL,
  `price` VARCHAR(50) NOT NULL,
  `price_en` VARCHAR(50) DEFAULT NULL,
  `description` TEXT,
  `description_en` TEXT DEFAULT NULL,
  `position` INT DEFAULT 0,
  `is_featured` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица карточек «Обо мне»
CREATE TABLE IF NOT EXISTS `about_cards` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `title_en` VARCHAR(200) DEFAULT NULL,
  `description` TEXT,
  `description_en` TEXT DEFAULT NULL,
  `image_url` VARCHAR(500) DEFAULT NULL,
  `position` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица контактной информации
CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `address_line1` VARCHAR(200),
  `address_line1_en` VARCHAR(200) DEFAULT NULL,
  `address_line2` VARCHAR(200),
  `address_line2_en` VARCHAR(200) DEFAULT NULL,
  `address_line3` VARCHAR(200),
  `address_line3_en` VARCHAR(200) DEFAULT NULL,
  `whatsapp` VARCHAR(50),
  `instagram` VARCHAR(100),
  `youtube` VARCHAR(500) DEFAULT NULL,
  `map_url` VARCHAR(500),
  `hours` TEXT,
  `hours_en` TEXT DEFAULT NULL,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица изображений карусели
CREATE TABLE IF NOT EXISTS `carousel_images` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `image_url` VARCHAR(500) NOT NULL,
  `alt_text` VARCHAR(200) DEFAULT NULL,
  `alt_text_en` VARCHAR(200) DEFAULT NULL,
  `position` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Вставка начальных данных (синхронизировано с сайтом)
-- ============================================

-- Настройки героя
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_value_en`, `setting_type`) VALUES
('hero_title', 'школа балета', 'Ballet school', 'text'),
('hero_subtitle', 'Творю на стыке балета конTEMporari и театра', 'Creating at the intersection of ballet, contemporary and theater', 'text'),
('hero_cta', 'Записаться на пробное занятие', 'Book a trial class', 'text');

-- Тарифы
INSERT INTO `pricing_tiers` (`name`, `name_en`, `price`, `price_en`, `description`, `description_en`, `position`, `is_featured`) VALUES
('8 занятий', '8 classes', '4500 сом', '4500 som', '1 ЗАМОРОЗКА + КОМФОРТНЫЙ БАЗОВЫЙ РИТМ', '1 FREEZE + COMFORTABLE BASIC RATE', 1, 0),
('12 занятий', '12 classes', '6500 сом', '6500 som', 'ОПТИМАЛЬНО ДЛЯ СТАБИЛЬНОГО ПРОГРЕССА', 'OPTIMAL FOR STABLE PROGRESS', 2, 0),
('16 занятий', '16 classes', '8000 сом', '8000 som', 'МАКСИМАЛЬНЫЙ РЕЗУЛЬАТ', 'MAXIMUM RESULT', 3, 1),
('Индивидуальный', 'Individual', '4000 сом', '4000 som', 'ИНДИВИДУАЛЬНАЯ ТРЕНИРОВКА СО МНОЙ', 'INDIVIDUAL TRAINING WITH ME', 4, 0),
('full pass', 'full pass', '4000 сом', '4000 som', 'БЕЗ ОГРАНИЧЕНИЙ НА МЕСЯЦ ДЛЯ ПОЛНОГО ПОГРУЖЕНИЯ', 'UNLIMITED FOR A MONTH FOR FULL IMMERSION', 5, 0);

-- Карточки «Обо мне»
INSERT INTO `about_cards` (`title`, `title_en`, `description`, `description_en`, `image_url`, `position`) VALUES
('Хореография', 'Choreography', 'Помогаю обрести уверенность в движении.', 'Helping to gain confidence in movement.', 'assets/about-2.webp', 1),
('Пластический перформанс', 'Plastic performance', 'Работаю с актерами и профессиональными танцорами', 'Working with actors and professional dancers', 'assets/about-1.webp', 2),
('Режиссура движения', 'Movement directing', 'Разрабатываю постановки «под ключ»', 'Developing turnkey productions', 'assets/about-3.webp', 3),
('балет - contemporary', 'Ballet - contemporary', 'Работаю со взрослыми', 'Working with adults', 'assets/about-4.webp', 4);

-- Контактная информация
INSERT INTO `contact_info` (`address_line1`, `address_line1_en`, `address_line2`, `address_line2_en`, `address_line3`, `address_line3_en`, `whatsapp`, `instagram`, `youtube`, `map_url`, `hours`, `hours_en`) VALUES
('Улица Чуйкова, 136/3', 'Chuykova St, 136/3', 'Valery ballet', 'Valery ballet', 'Студия балета для взрослых', 'Adult ballet studio', '+996 776 950 005', '@valery_ballet.kg', 'https://www.youtube.com/@valery_ballet', 'https://2gis.kg/bishkek/firm/70000001091857697', 'Пн–Пт: 10:00 — 20:00\nСб: 11:00 — 18:00\nВс: выходной', 'Mon–Fri: 10:00 — 20:00\nSat: 11:00 — 18:00\nSun: closed');

-- Изображения карусели
INSERT INTO `carousel_images` (`image_url`, `alt_text`, `alt_text_en`, `position`, `is_active`) VALUES
('assets/aurora-1.webp', 'Современный балет', 'Modern ballet', 1, 1),
('assets/aurora-2.webp', 'Современный балет', 'Modern ballet', 2, 1);

-- ============================================
-- Готово! Теперь настройте config.php с данными из InfinityFree
-- ============================================