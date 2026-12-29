-- ============================================
-- SQL для создания таблиц базы данных
-- Выполните это в phpMyAdmin на InfinityFree
-- ============================================

CREATE DATABASE IF NOT EXISTS `valeryballet_cms` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `valeryballet_cms`;

-- Таблица настроек сайта (герой, контакты, общие настройки)
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key` VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT,
  `setting_type` ENUM('text', 'textarea', 'url', 'number') DEFAULT 'text',
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица тарифов (цены)
CREATE TABLE IF NOT EXISTS `pricing_tiers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `price` VARCHAR(50) NOT NULL,
  `description` TEXT,
  `position` INT DEFAULT 0,
  `is_featured` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица карточек «Обо мне»
CREATE TABLE IF NOT EXISTS `about_cards` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT,
  `image_url` VARCHAR(500) DEFAULT NULL,
  `position` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица контактной информации
CREATE TABLE IF NOT EXISTS `contact_info` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `address_line1` VARCHAR(200),
  `address_line2` VARCHAR(200),
  `address_line3` VARCHAR(200),
  `whatsapp` VARCHAR(50),
  `instagram` VARCHAR(100),
  `map_url` VARCHAR(500),
  `hours` TEXT,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- Вставка начальных данных (синхронизировано с сайтом)
-- ============================================

-- Настройки героя
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_type`) VALUES
('hero_title', 'школа балета', 'text'),
('hero_subtitle', 'Творю на стыке балета контемпорари и театра', 'text'),
('hero_cta', 'Записаться на пробное занятие', 'text');

-- Тарифы
INSERT INTO `pricing_tiers` (`name`, `price`, `description`, `position`, `is_featured`) VALUES
('8 занятий', '4500 сом', '1 ЗАМОРОЗКА + КОМФОРТНЫЙ БАЗОВЫЙ РИТМ', 1, 0),
('12 занятий', '6500 сом', 'ОПТИМАЛЬНО ДЛЯ СТАБИЛЬНОГО ПРОГРЕССА', 2, 0),
('16 занятий', '8000 сом', 'МАКСИМАЛЬНЫЙ РЕЗУЛЬАТ', 3, 1),
('Индивидуальный', '4000 сом', 'ИНДИВИДУАЛЬНАЯ ТРЕНИРОВКА СО МНОЙ', 4, 0),
('full pass', '4000 сом', 'БЕЗ ОГРАНИЧЕНИЙ НА МЕСЯЦ ДЛЯ ПОЛНОГО ПОГРУЖЕНИЯ', 5, 0);

-- Карточки «Обо мне»
INSERT INTO `about_cards` (`title`, `description`, `image_url`, `position`) VALUES
('Хореография', 'Помогаю обрести уверенность в движении.', 'assets/about-2.webp', 1),
('Пластический перформанс', 'Работаю с актерами и профессиональными танцорами', 'assets/about-1.webp', 2),
('Режиссура движения', 'Разрабатываю постановки «под ключ»', 'assets/about-3.webp', 3),
('балет - contemporary', 'Работаю со взрослыми', 'assets/about-4.webp', 4);

-- Контактная информация
INSERT INTO `contact_info` (`address_line1`, `address_line2`, `address_line3`, `whatsapp`, `instagram`, `map_url`, `hours`) VALUES
('Улица Чуйкова, 136/3', 'Valery ballet', 'Студия балета для взрослых', '+996 776 950 005', '@valery_ballet.kg', 'https://2gis.kg/bishkek/firm/70000001091857697', 'Пн–Пт: 10:00 — 20:00\nСб: 11:00 — 18:00\nВс: выходной');

-- ============================================
-- Готово! Теперь настройте config.php с данными из InfinityFree
-- ============================================