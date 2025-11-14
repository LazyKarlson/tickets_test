<?php
namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Response;
use App\Models\Task;
use App\Models\Tag;
use App\Models\TaskTag;

class TaskController {
    private $taskModel;
    private $tagModel;
    private $taskTagModel;

    public function __construct(Database $db) {
        $this->taskModel = new Task($db);
        $this->tagModel = new Tag($db);
        $this->taskTagModel = new TaskTag($db);
    }

    public function index() {
        Auth::requireAuth();
        
        $filters = [];
        $orderBy = $_GET['order_by'] ?? 'created_at';
        $orderDir = $_GET['order_dir'] ?? 'DESC';

        if (isset($_GET['status_id'])) {
            $filters['status_id'] = $_GET['status_id'];
        }

        if (isset($_GET['search'])) {
            $filters['search'] = $_GET['search'];
        }

        // Если клиент - показываем только его задачи
        if (Auth::isClient()) {
            $tasks = $this->taskModel->getByUserId(Auth::id(), $filters, $orderBy, $orderDir);
        } else {
            // Админ видит все задачи
            $tasks = $this->taskModel->getAll($filters, $orderBy, $orderDir);
        }

        // Добавляем теги к каждой задаче
        foreach ($tasks as &$task) {
            $task->tags = $this->tagModel->getByTaskId($task->id);
        }

        Response::success(['tasks' => $tasks]);
    }

    public function show($id) {
        Auth::requireAuth();
        
        $task = $this->taskModel->getById($id);
        
        if (!$task) {
            Response::notFound('Task not found');
        }

        // Клиент может видеть только свои задачи
        if (Auth::isClient() && $task->user_id != Auth::id()) {
            Response::forbidden('Access denied');
        }

        $task->tags = $this->tagModel->getByTaskId($task->id);

        Response::success(['task' => $task]);
    }

    public function create() {
        Auth::requireAuth();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['title']) || empty($data['description'])) {
            Response::error('Title and description are required');
        }

        $taskId = $this->taskModel->create(Auth::id(), $data['title'], $data['description']);
        
        if ($taskId) {
            Response::success(['task_id' => $taskId], 'Task created successfully');
        } else {
            Response::error('Failed to create task');
        }
    }

    public function update($id) {
        Auth::requireAuth();
        
        $task = $this->taskModel->getById($id);
        
        if (!$task) {
            Response::notFound('Task not found');
        }

        // Клиент может редактировать только свои задачи
        if (Auth::isClient() && $task->user_id != Auth::id()) {
            Response::forbidden('Access denied');
        }

        $data = json_decode(file_get_contents('php://input'), true);

        $title = $data['title'] ?? $task->title;
        $description = $data['description'] ?? $task->description;
        $statusId = $data['status_id'] ?? $task->status_id;

        // Клиент не может менять статус
        if (Auth::isClient()) {
            $statusId = $task->status_id;
        }

        $result = $this->taskModel->update($id, $statusId, $title, $description);
        
        // Обновляем теги (только админ)
        if (Auth::isAdmin() && isset($data['tag_ids'])) {
            $this->taskTagModel->setTaskTags($id, $data['tag_ids']);
        }

        if ($result) {
            Response::success([], 'Task updated successfully');
        } else {
            Response::error('Failed to update task');
        }
    }

    public function updateStatus($id) {
        Auth::requireAdmin();
        
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!isset($data['status_id'])) {
            Response::error('Status ID is required');
        }

        $result = $this->taskModel->updateStatus($id, $data['status_id']);
        
        if ($result) {
            Response::success([], 'Status updated successfully');
        } else {
            Response::error('Failed to update status');
        }
    }

    public function delete($id) {
        Auth::requireAdmin();
        
        $result = $this->taskModel->delete($id);
        
        if ($result) {
            Response::success([], 'Task deleted successfully');
        } else {
            Response::error('Failed to delete task');
        }
    }
}

