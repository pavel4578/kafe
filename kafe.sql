-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Дек 15 2026 г., 12:36
-- Версия сервера: 5.7.39-log
-- Версия PHP: 7.4.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `kafe`
--

-- --------------------------------------------------------

--
-- Структура таблицы `blyuda`
--

CREATE TABLE `blyuda` (
  `id_blyudo` int(11) NOT NULL,
  `id_kategoriya` int(11) NOT NULL,
  `nazvanie` varchar(150) NOT NULL,
  `foto` varchar(255) NOT NULL,
  `cena` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `blyuda`
--

INSERT INTO `blyuda` (`id_blyudo`, `id_kategoriya`, `nazvanie`, `foto`, `cena`) VALUES
(1, 1, 'Борщ домашний', 'img/1.jpg', 350),
(2, 2, 'Салат Цезарь', 'img/2.jpg', 420),
(3, 3, 'Морс ягодный', 'img/3.jpg', 150);

-- --------------------------------------------------------

--
-- Структура таблицы `kategorii`
--

CREATE TABLE `kategorii` (
  `id_kategoriya` int(11) NOT NULL,
  `nazvanie_kat` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `kategorii`
--

INSERT INTO `kategorii` (`id_kategoriya`, `nazvanie_kat`) VALUES
(1, 'Горячие блюда'),
(2, 'Салаты'),
(3, 'Напитки');

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `login` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(150) NOT NULL,
  `tel` varchar(20) NOT NULL,
  `role` varchar(50) NOT NULL DEFAULT 'Клиент',
  `fio` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`id_user`, `login`, `password`, `email`, `tel`, `role`, `fio`) VALUES
(1, '111', '111', 'admin@mail.ru', '+79991112233', 'Менеджер', 'Петров Петр Петрович'),
(2, '222', '222', 'user@mail.ru', '+79994445566', 'Клиент', 'Иванов иван Иванович');

-- --------------------------------------------------------

--
-- Структура таблицы `zakazy`
--

CREATE TABLE `zakazy` (
  `id_zakaz` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_blyudo` int(11) NOT NULL,
  `data_zakaza` date NOT NULL,
  `kolichestvo` int(11) NOT NULL,
  `itogo_cena` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `blyuda`
--
ALTER TABLE `blyuda`
  ADD PRIMARY KEY (`id_blyudo`),
  ADD KEY `id_kategoriya` (`id_kategoriya`);

--
-- Индексы таблицы `kategorii`
--
ALTER TABLE `kategorii`
  ADD PRIMARY KEY (`id_kategoriya`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- Индексы таблицы `zakazy`
--
ALTER TABLE `zakazy`
  ADD PRIMARY KEY (`id_zakaz`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_blyudo` (`id_blyudo`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `blyuda`
--
ALTER TABLE `blyuda`
  MODIFY `id_blyudo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `kategorii`
--
ALTER TABLE `kategorii`
  MODIFY `id_kategoriya` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `zakazy`
--
ALTER TABLE `zakazy`
  MODIFY `id_zakaz` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `blyuda`
--
ALTER TABLE `blyuda`
  ADD CONSTRAINT `blyuda_ibfk_1` FOREIGN KEY (`id_kategoriya`) REFERENCES `kategorii` (`id_kategoriya`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `zakazy`
--
ALTER TABLE `zakazy`
  ADD CONSTRAINT `zakazy_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `zakazy_ibfk_2` FOREIGN KEY (`id_blyudo`) REFERENCES `blyuda` (`id_blyudo`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
