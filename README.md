# Трекер обращений клиентов

Система для управления обращениями клиентов с разделением на клиентскую и административную части.


Создайте базу данных MySQL:

```sql
CREATE DATABASE tickets_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Импортируйте схему базы данных с тестовыми данными:

```bash
mysql -u root -p tickets_tracker < db.sql
```
В базе админ и 10 пользователей (user1-user10) с паролем `user123`
- 20 обращений 
- Статусы для задач

Отредактируйте `config/database.php` и укажите свои данные для подключения к MySQL:

```php
return [
    'host' => 'localhost',
    'dbname' => 'tickets_tracker',
    'username' => 'ваш_пользователь',
    'password' => 'ваш_пароль',
    'charset' => 'utf8mb4'
];
```

Установите зависимости
```bash
composer install
```

Запустите сервер
```bash
./start-server.sh
```

http://localhost:8000

### Тестовые учетные данные

**Администратор:**
- Логин: `admin`
- Пароль: `admin123`

## API Endpoints

### Аутентификация

- `POST /api/auth/register` - Регистрация
- `POST /api/auth/login` - Вход
- `POST /api/auth/logout` - Выход
- `GET /api/auth/me` - Получить текущего пользователя

### Задачи

- `GET /api/tasks` - Список задач
- `GET /api/tasks/:id` - Получить задачу
- `POST /api/tasks` - Создать задачу
- `PUT /api/tasks/:id` - Обновить задачу
- `PUT /api/tasks/:id/status` - Обновить статус (только админ)
- `DELETE /api/tasks/:id` - Удалить задачу (только админ)

### Комментарии

- `GET /api/tasks/:taskId/comments` - Список комментариев
- `POST /api/tasks/:taskId/comments` - Добавить комментарий
- `DELETE /api/tasks/:taskId/comments/:commentId` - Удалить комментарий (только админ)

### Теги

- `GET /api/tags` - Список тегов
- `GET /api/tags/:id` - Получить тег
- `POST /api/tags` - Создать тег (только админ)
- `PUT /api/tags/:id` - Обновить тег (только админ)
- `DELETE /api/tags/:id` - Удалить тег (только админ)

### Статусы

- `GET /api/statuses` - Список статусов
- `GET /api/statuses/:id` - Получить статус
- `POST /api/statuses` - Создать статус (только админ)
- `PUT /api/statuses/:id` - Обновить статус (только админ)
- `DELETE /api/statuses/:id` - Удалить статус (только админ)

## Структура проекта

```
tickets_test/
├── config/              # Конфигурационные файлы
├── public/              # Публичная директория
│   ├── css/            # Стили
│   ├── js/             # JavaScript файлы
│   ├── index.html      # Страница авторизации
│   ├── client.html     # Клиентская панель
│   ├── admin.html      # Админ панель
│   └── api.php         # API endpoint
├── src/                 # Исходный код
│   ├── Controllers/    # Контроллеры
│   ├── Models/         # Модели
│   └── Helpers/        # Вспомогательные классы
├── vendor/              # Composer автозагрузка
├── db.sql              # Схема базы данных
└── composer.json       # Composer конфигурация
```


