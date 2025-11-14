<?php

require_once __DIR__ . '/../src/Helpers/bootstrap.php';

use App\Controllers\Database;
use App\Controllers\AuthController;
use App\Controllers\TaskController;
use App\Controllers\CommentController;
use App\Controllers\TagController;
use App\Controllers\StatusController;
use App\Helpers\Router;

// Подключение к БД
$dbConfig = require __DIR__ . '/../config/database.php';
$db = new Database(
    $dbConfig['host'],
    $dbConfig['dbname'],
    $dbConfig['username'],
    $dbConfig['password']
);

// Инициализация контроллеров
$authController = new AuthController($db);
$taskController = new TaskController($db);
$commentController = new CommentController($db);
$tagController = new TagController($db);
$statusController = new StatusController($db);

// Создание роутера
$router = new Router();

// Auth routes
$router->post('/auth/register', [$authController, 'register']);
$router->post('/auth/login', [$authController, 'login']);
$router->post('/auth/logout', [$authController, 'logout']);
$router->get('/auth/me', [$authController, 'me']);

// Task routes
$router->get('/tasks', [$taskController, 'index']);
$router->get('/tasks/:id', [$taskController, 'show']);
$router->post('/tasks', [$taskController, 'create']);
$router->put('/tasks/:id', [$taskController, 'update']);
$router->put('/tasks/:id/status', [$taskController, 'updateStatus']);
$router->delete('/tasks/:id', [$taskController, 'delete']);

// Comment routes
$router->get('/tasks/:taskId/comments', [$commentController, 'index']);
$router->post('/tasks/:taskId/comments', [$commentController, 'create']);
$router->delete('/tasks/:taskId/comments/:commentId', [$commentController, 'delete']);

// Tag routes
$router->get('/tags', [$tagController, 'index']);
$router->get('/tags/:id', [$tagController, 'show']);
$router->post('/tags', [$tagController, 'create']);
$router->put('/tags/:id', [$tagController, 'update']);
$router->delete('/tags/:id', [$tagController, 'delete']);

// Status routes
$router->get('/statuses', [$statusController, 'index']);
$router->get('/statuses/:id', [$statusController, 'show']);
$router->post('/statuses', [$statusController, 'create']);
$router->put('/statuses/:id', [$statusController, 'update']);
$router->delete('/statuses/:id', [$statusController, 'delete']);

// Запуск роутера
$router->dispatch();

