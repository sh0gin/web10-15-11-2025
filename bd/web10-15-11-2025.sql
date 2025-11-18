-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0
-- Время создания: Ноя 18 2025 г., 07:45
-- Версия сервера: 8.0.41
-- Версия PHP: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `web10-15-11-2025`
--

-- --------------------------------------------------------

--
-- Структура таблицы `route`
--

CREATE TABLE `route` (
  `id` int NOT NULL,
  `number` int NOT NULL,
  `users_in_day` int NOT NULL,
  `count_stop` int NOT NULL,
  `count_cars` int NOT NULL,
  `type_transport_id` int NOT NULL,
  `way_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `route`
--

INSERT INTO `route` (`id`, `number`, `users_in_day`, `count_stop`, `count_cars`, `type_transport_id`, `way_id`) VALUES
(3, 1, 23, 23, 23, 1, 2),
(4, 2, 23, 23, 23, 2, 2),
(5, 5, 5, 5, 5, 3, 1),
(6, 34, 34, 4, 3, 3, 3);

-- --------------------------------------------------------

--
-- Структура таблицы `type_transport`
--

CREATE TABLE `type_transport` (
  `id` int NOT NULL,
  `average_speed` int NOT NULL,
  `title` varchar(255) NOT NULL,
  `count_car` int NOT NULL,
  `cost` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `type_transport`
--

INSERT INTO `type_transport` (`id`, `average_speed`, `title`, `count_car`, `cost`) VALUES
(1, 15, 'Троллейбус', 17, 35),
(2, 25, 'Автобус', 15, 45),
(3, 15, 'Трамвай', 15, 35);

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `login` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `authKey` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `phone` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id`, `login`, `email`, `username`, `password`, `authKey`, `phone`) VALUES
(1, '111111', '111111@1.ru', '111111', '$2y$13$fsL3WHx8ubbgNhhsk4ZZJOgzPDXca4HzBk0rz.Q/RHJig7wXwsbJ6', NULL, '111111');

-- --------------------------------------------------------

--
-- Структура таблицы `way`
--

CREATE TABLE `way` (
  `id` int NOT NULL,
  `end` varchar(255) NOT NULL,
  `start` varchar(255) NOT NULL,
  `length` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `way`
--

INSERT INTO `way` (`id`, `end`, `start`, `length`) VALUES
(1, 'Ветеранов', 'Московская', 115),
(2, 'Новочеркасская', 'Ленинский проспект', 115),
(3, 'Ветеранов', 'Автово', 3);

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `route`
--
ALTER TABLE `route`
  ADD PRIMARY KEY (`id`),
  ADD KEY `type_transport_id` (`type_transport_id`),
  ADD KEY `way_id` (`way_id`);

--
-- Индексы таблицы `type_transport`
--
ALTER TABLE `type_transport`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `way`
--
ALTER TABLE `way`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `route`
--
ALTER TABLE `route`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `type_transport`
--
ALTER TABLE `type_transport`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `way`
--
ALTER TABLE `way`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `route`
--
ALTER TABLE `route`
  ADD CONSTRAINT `route_ibfk_1` FOREIGN KEY (`type_transport_id`) REFERENCES `type_transport` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `route_ibfk_2` FOREIGN KEY (`way_id`) REFERENCES `way` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
