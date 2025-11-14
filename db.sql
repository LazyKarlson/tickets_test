SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

--CREATE DATABASE `tickets_tracker` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `tickets_tracker`;


DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('client','admin') DEFAULT 'client',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1,	'admin',	'$2y$12$ct/yRwlY4Joqm36ZQKSUc.k.vUW7Xezid6DNN6jZLTzly6RUN8EJ.',	'admin',	'2025-11-14 13:13:02'),
(2,	'user1',	'$2y$12$ZCINim/Qpy0BB03uAPDETevC1CnjNJY75Fm1B9WwP30KFyizt7fc6',	'client',	'2025-11-14 13:14:09'),
(3,	'user2',	'$2y$12$ThU4kXYT8rFUH3MTitdsUOfkGvobft39/LrzCpkMzaRPg951Y7xVC',	'client',	'2025-11-14 13:14:09'),
(4,	'user3',	'$2y$12$qum50Xy56zQL1KFq0193V.d7mEZdJ..PZe/xCUZMTmQ8yOZrC3q2O',	'client',	'2025-11-14 13:14:09'),
(5,	'user4',	'$2y$12$QjM5Z1ZxmXJanGwkNBMbku6pgkQRtp84voyceElB0ZiWBnt0UcFu.',	'client',	'2025-11-14 13:14:09'),
(6,	'user5',	'$2y$12$8MPj4o46tI43uUQ5wdbDuO7Jd51OoykCHtdxdrH9e0aODpR0E2nnO',	'client',	'2025-11-14 13:14:10'),
(7,	'user6',	'$2y$12$Ep0j6gjkIpqGDA4J/HT61ebCcyY.bfW8P/1XdlFKttkDlipf3e0Qe',	'client',	'2025-11-14 13:14:10'),
(8,	'user7',	'$2y$12$cQIft9SYiv/g/NQOf.2mDOB2JGBzOCwy6/UThSZZz4mTo7r3E/xa2',	'client',	'2025-11-14 13:14:10'),
(9,	'user8',	'$2y$12$LSUT/4xyQgaI9ZNFCkaTveuNjbZBBXnohrcVUvQsQc9A09EY.GBHK',	'client',	'2025-11-14 13:14:10'),
(10,	'user9',	'$2y$12$aDepR4dx4agTZfszKXA34.EDwQ09eZvFpJhn9yd5D8z8CT0KX9cVW',	'client',	'2025-11-14 13:14:11'),
(11,	'user10',	'$2y$12$f7vbCIUbwq5T/qWePiH4FurRS9vO178FA/9eDdgT/ebfKdkGMzG7e',	'client',	'2025-11-14 13:14:11');


DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `task_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `comment` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `task_id` (`task_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `statuses`;
CREATE TABLE `statuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `statuses` (`id`, `name`) VALUES
(4,	'Done'),
(2,	'InProgress'),
(3,	'Ready For Review'),
(1,	'ToDo');

DROP TABLE IF EXISTS `tags`;
CREATE TABLE `tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `tasks`;
CREATE TABLE `tasks` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status_id` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status_id` (`status_id`),
  CONSTRAINT `tasks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `tasks_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `tasks` (`id`, `user_id`, `title`, `description`, `status_id`, `created_at`, `updated_at`) VALUES
(1,	2,	'Проблема с авторизацией в системе',	'Не могу войти в личный кабинет. При вводе правильного пароля система выдает ошибку \"Неверные учетные данные\".',	3,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(2,	2,	'Вопрос по тарификации услуг',	'Подскажите, пожалуйста, какие тарифные планы доступны для корпоративных клиентов? Интересует пакет на 50+ пользователей.',	1,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(3,	3,	'Ошибка при загрузке документов',	'При попытке загрузить файл размером более 5 МБ появляется ошибка. Можно ли увеличить лимит загрузки файлов?',	4,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(4,	3,	'Запрос на добавление новой функции',	'Было бы удобно иметь возможность экспорта отчетов в формате Excel. Планируется ли добавление такой функции?',	1,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(5,	4,	'Медленная работа системы в часы пик',	'В период с 9:00 до 11:00 система работает очень медленно. Страницы загружаются по 10-15 секунд. Можно ли это исправить?',	3,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(6,	4,	'Не приходят уведомления на email',	'Настроил получение уведомлений на почту, но письма не приходят. Проверил папку \"Спам\" - там тоже ничего нет.',	1,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(7,	5,	'Вопрос по интеграции с CRM',	'Есть ли возможность интеграции вашей системы с Bitrix24? Если да, то какие данные можно синхронизировать?',	1,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(8,	5,	'Ошибка 500 при сохранении данных',	'При попытке сохранить изменения в профиле появляется ошибка 500. Пробовал в разных браузерах - результат одинаковый.',	4,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(9,	6,	'Запрос на восстановление данных',	'Случайно удалил важные документы из системы. Есть ли возможность восстановить их из резервной копии за вчерашний день?',	1,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(10,	6,	'Предложение по улучшению интерфейса',	'Было бы удобнее, если бы кнопка \"Создать задачу\" находилась в верхней части страницы, а не внизу. Так быстрее доступ.',	2,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(11,	7,	'Проблема с отображением на мобильных',	'На смартфоне некоторые элементы интерфейса выходят за границы экрана. Тестировал на iPhone 12 и Samsung Galaxy S21.',	1,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(12,	7,	'Вопрос по безопасности данных',	'Какие меры безопасности применяются для защиты персональных данных? Есть ли сертификаты соответствия стандартам?',	2,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(13,	8,	'Не работает поиск по документам',	'Функция поиска не находит документы по ключевым словам. При этом документы точно есть в системе, вижу их в списке.',	1,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(14,	8,	'Запрос на обучение сотрудников',	'Планируем внедрить систему в компании. Проводите ли вы обучающие вебинары или есть видеоинструкции для новых пользователей?',	4,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(15,	9,	'Ошибка при экспорте отчета',	'При попытке экспортировать отчет в PDF формат файл скачивается поврежденным. Adobe Reader не может его открыть.',	3,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(16,	9,	'Вопрос по API документации',	'Где можно найти актуальную документацию по API? Нужно настроить автоматическую выгрузку данных в нашу систему учета.',	3,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(17,	10,	'Проблема с двухфакторной аутентификацией',	'Включил 2FA, но коды из приложения Google Authenticator не подходят. Пробовал синхронизировать время - не помогло.',	3,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(18,	10,	'Запрос на изменение прав доступа',	'Необходимо предоставить доступ к разделу \"Отчеты\" для нового сотрудника. Как это можно сделать через админ-панель?',	4,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(19,	11,	'Не сохраняются настройки фильтров',	'Настраиваю фильтры в таблице задач, но после перезагрузки страницы они сбрасываются. Можно ли сохранять их автоматически?',	2,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11'),
(20,	11,	'Вопрос по продлению подписки',	'Подписка заканчивается через неделю. Как можно продлить её на год? Есть ли скидки при оплате за длительный период?',	4,	'2025-11-14 13:14:11',	'2025-11-14 13:14:11');

DROP TABLE IF EXISTS `task_tags`;
CREATE TABLE `task_tags` (
  `task_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL,
  PRIMARY KEY (`task_id`,`tag_id`),
  KEY `tag_id` (`tag_id`),
  CONSTRAINT `task_tags_ibfk_1` FOREIGN KEY (`task_id`) REFERENCES `tasks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `task_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
