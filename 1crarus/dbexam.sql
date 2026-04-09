-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Мар 25 2026 г., 11:25
-- Версия сервера: 10.3.13-MariaDB-log
-- Версия PHP: 7.1.32

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `dbexam`
--

-- --------------------------------------------------------

--
-- Структура таблицы `passlog`
--

CREATE TABLE `passlog` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `login` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `passlog`
--

INSERT INTO `passlog` (`id`, `user_id`, `login`, `password`) VALUES
(1, 1, 'ivan2024', '1234'),
(2, 2, 'oleg2024', '1234'),
(3, 3, 'petr2024', '5678'),
(4, 4, 'AdmRarus', 'RarusPnz');

-- --------------------------------------------------------

--
-- Структура таблицы `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'Кто оставил заявку',
  `client_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` enum('Создать ИБ','Редактировать ИБ','Обновление ИБ','Удаление ИБ') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Новая','Подтвержденная','В работе','Завершено') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Новая',
  `payment_type` enum('по договору ИТС','оплатить специалисту') COLLATE utf8mb4_unicode_ci NOT NULL,
  `admin_message` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_feedback` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date` datetime NOT NULL COMMENT 'Дата и время заявки'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `requests`
--

INSERT INTO `requests` (`id`, `user_id`, `client_phone`, `action`, `status`, `payment_type`, `admin_message`, `client_feedback`, `date`) VALUES
(1, 1, '+7(800)555-35-35', 'Создать ИБ', 'Подтвержденная', 'по договору ИТС', 'Ожидайте связи от специалиста', NULL, '2024-01-15 10:00:00'),
(2, 1, '+7(800)555-35-35', 'Обновление ИБ', 'Завершено', 'по договору ИТС', 'Обновление выполнено успешно', 'Спасибо, все отлично!', '2024-01-16 14:30:00'),
(3, 2, '+7(800)555-35-36', 'Редактировать ИБ', 'В работе', 'оплатить специалисту', 'Приступаем к редактированию', NULL, '2024-01-17 11:15:00'),
(4, 3, '+7(800)555-35-37', 'Удаление ИБ', 'Новая', 'по договору ИТС', NULL, NULL, '2024-01-18 09:45:00'),
(5, 2, '+7(800)555-35-36', 'Обновление ИБ', 'Завершено', 'оплатить специалисту', 'Обновление завершено', 'Работой доволен', '2024-01-19 16:20:00');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `client_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organization` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `client_name`, `organization`, `phone`, `email`) VALUES
(1, 'Иван Иванович Иванов', 'ООО \"Ромашка\"', '+7(800)555-35-35', 'ivan@gmail.com'),
(2, 'Олег Олегович Олегов', 'ИП Олегов', '+7(800)555-35-36', 'oleg@gmail.com'),
(3, 'Петр Петрович Петров', 'ООО \"Василек\"', '+7(800)555-35-37', 'petr@gmail.com'),
(4, 'Admin', '1C-Rarus', '+7(900)316-66-36', 'stalkers2690@gmail.com');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `passlog`
--
ALTER TABLE `passlog`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_date` (`date`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `passlog`
--
ALTER TABLE `passlog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `passlog`
--
ALTER TABLE `passlog`
  ADD CONSTRAINT `passlog_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `requests`
--
ALTER TABLE `requests`
  ADD CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
