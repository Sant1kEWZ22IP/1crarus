-- phpMyAdmin SQL Dump
-- version 4.9.0.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `database`
--

-- --------------------------------------------------------

--
-- Сначала создаём таблицу categories
--

CREATE TABLE IF NOT EXISTS `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Затем создаём таблицу users
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(50) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `surname` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Затем создаём таблицу catalog БЕЗ внешнего ключа сначала
--

CREATE TABLE IF NOT EXISTS `catalog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_slug` varchar(50) DEFAULT NULL,
  `name` varchar(50) NOT NULL,
  `descript` varchar(500) NOT NULL,
  `price` int(20) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `category_slug` (`category_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Затем создаём таблицу passlog
--

CREATE TABLE IF NOT EXISTS `passlog` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(20) NOT NULL DEFAULT 0,
  `login` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `login` (`login`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Затем создаём таблицу requests
--

CREATE TABLE IF NOT EXISTS `requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `product_type` varchar(150) NOT NULL,
  `product` varchar(150) NOT NULL,
  `date` datetime NOT NULL,
  `street` varchar(150) NOT NULL,
  `home` int(11) NOT NULL,
  `apart` int(11) DEFAULT NULL,
  `price` int(50) NOT NULL,
  `status` enum('Новая','В ожидании сборки','Сборка','Ожидает курьера','Передан курьеру','Доставлен') NOT NULL DEFAULT 'Новая',
  `admmes` varchar(500) DEFAULT NULL,
  `payment` enum('Наличными','Переводом по номеру') NOT NULL,
  `review` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Затем создаём таблицу promotions
--

CREATE TABLE IF NOT EXISTS `promotions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `logo_path` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `descript` text NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Заполняем таблицы данными
--

-- Вставляем категории
INSERT INTO `categories` (`id`, `slug`, `name`, `description`, `image`) VALUES
(1, 'chocolate', 'Шоколадные конфеты', 'Ассорти из шоколадных конфет ручной работы', 'choco.png'),
(2, 'waffle', 'Вафельные конфеты', 'Хрустящие вафельные конфеты с нежными начинками', 'waf.png'),
(3, 'lollipops', 'Леденцы', 'Ароматные леденцы различных форм и вкусов', 'led.png'),
(4, 'cakes', 'Торты и пирожные', 'Изысканные торты и пирожные на заказ', 'tort.jpg'),
(5, 'icecream', 'Мороженое', 'Натуральное мороженое из свежих сливок', 'morozh.jpg'),
(6, 'gifts', 'Подарочные наборы', 'Эксклюзивные подарочные коробки', 'nab.png');

-- Вставляем пользователей
INSERT INTO `users` (`id`, `name`, `surname`, `email`, `phone`, `city`) VALUES
(11, 'Александр', 'Егоров', 'stalkers2690@gmail.com', '+7(900)316-66-36', NULL),
(12, 'Павел', 'Администраторов', 'adm@mail.com', '+7(900)316-66-36', NULL);

-- Вставляем товары в каталог
INSERT INTO `catalog` (`id`, `category_slug`, `name`, `descript`, `price`) VALUES
-- Шоколадные конфеты
(NULL, 'chocolate', 'Шоколадные трюфели', 'Нежные трюфели с какао', 850),
(NULL, 'chocolate', 'Конфеты "Ассорти"', 'Набор из 10 разных шоколадных конфет', 750),
(NULL, 'chocolate', 'Шоколадные фигурки', 'Фигурки из белого и молочного шоколада', 1200),
(NULL, 'chocolate', 'Конфеты с орехами', 'Шоколадные конфеты с фундуком и миндалем', 900),

-- Вафельные конфеты
(NULL, 'waffle', 'Вафли "Хрустяшка"', 'Классические хрустящие вафли', 650),
(NULL, 'waffle', 'Вафельные трубочки', 'Трубочки со сгущенкой и шоколадом', 700),
(NULL, 'waffle', 'Мини-вафли', 'Маленькие вафли в шоколадной глазури', 800),
(NULL, 'waffle', 'Вафли с ореховой пастой', 'Вафли с начинкой из лесных орехов', 950),

-- Леденцы
(NULL, 'lollipops', 'Леденцы на палочке', 'Классические фруктовые леденцы', 50),
(NULL, 'lollipops', 'Леденцы "Радуга"', 'Разноцветные леденцы с разными вкусами', 70),
(NULL, 'lollipops', 'Мятные леденцы', 'Освежающие леденцы с ментолом', 60),
(NULL, 'lollipops', 'Леденцы с игрушкой', 'Детские леденцы с сюрпризом внутри', 150),

-- Торты
(NULL, 'cakes', 'Торт "Наполеон"', 'Классический торт с заварным кремом', 1200),
(NULL, 'cakes', 'Пирожное "Эклер"', 'Заварное пирожное с кремом', 180),
(NULL, 'cakes', 'Торт "Красный бархат"', 'Яркий торт с творожным кремом', 1500),
(NULL, 'cakes', 'Пирожные "Макарон"', 'Французское миндальное печенье', 250),

-- Мороженое
(NULL, 'icecream', 'Пломбир ванильный', 'Классический пломбир 15% жирности', 400),
(NULL, 'icecream', 'Мороженое шоколадное', 'С какао и шоколадной крошкой', 450),
(NULL, 'icecream', 'Фруктовый лед', 'Освежающее мороженое из сока', 200),
(NULL, 'icecream', 'Мороженое с топпингом', 'С карамелью, орехами или ягодами', 600),

-- Подарочные наборы
(NULL, 'gifts', 'Набор "Сладкоежка"', 'Большой набор из 20 видов конфет', 2500),
(NULL, 'gifts', 'Коробка "Делюкс"', 'Эксклюзивная подарочная упаковка', 5000),
(NULL, 'gifts', 'Набор "Мини"', 'Небольшой набор для дегустации', 1200),
(NULL, 'gifts', 'Подарочный торт', 'Торт с индивидуальным дизайном', 3500);

-- Вставляем логины и пароли
INSERT INTO `passlog` (`id`, `user_id`, `login`, `password`) VALUES
(7, 11, 'Sant1kEWZ', '1234456789'),
(8, 12, 'Admin', '12345678');

-- Вставляем тестовую заявку
INSERT INTO `requests` (`id`, `user_id`, `product_type`, `product`, `date`, `street`, `home`, `apart`, `price`, `status`, `admmes`, `payment`, `review`) VALUES
(4, 11, 'Шоколадные конфеты', 'Шоколадные трюфели', '2025-12-03 20:59:00', 'Любятчики', 54, NULL, 1000, 'Новая', NULL, 'Наличными', '');

--
-- ТОЛЬКО ПОСЛЕ СОЗДАНИЯ ВСЕХ ТАБЛИЦ добавляем внешние ключи
--

-- Внешний ключ для таблицы catalog (должен быть добавлен ПОСЛЕ заполнения данных)
ALTER TABLE `catalog`
ADD CONSTRAINT `fk_catalog_category` 
FOREIGN KEY (`category_slug`) 
REFERENCES `categories` (`slug`) 
ON DELETE SET NULL 
ON UPDATE CASCADE;

-- Внешний ключ для таблицы requests
ALTER TABLE `requests`
ADD CONSTRAINT `fk_requests_users` 
FOREIGN KEY (`user_id`) 
REFERENCES `users` (`id`) 
ON DELETE CASCADE 
ON UPDATE CASCADE;

-- Внешний ключ для таблицы passlog
ALTER TABLE `passlog`
ADD CONSTRAINT `fk_passlog_users` 
FOREIGN KEY (`user_id`) 
REFERENCES `users` (`id`) 
ON DELETE CASCADE 
ON UPDATE CASCADE;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;