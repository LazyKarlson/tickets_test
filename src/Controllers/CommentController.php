<?php
namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Response;
use App\Models\Comment;
use App\Models\Task;

class CommentController {
    private $commentModel;
    private $taskModel;

    public function __construct(Database $db) {
        $this->commentModel = new Comment($db);
        $this->taskModel = new Task($db);
    }

    public function index($taskId) {
        Auth::requireAuth();
        
        $task = $this->taskModel->getById($taskId);
        
        if (!$task) {
            Response::notFound('Task not found');
        }

        // Клиент может видеть комментарии только к своим задачам
        if (Auth::isClient() && $task->user_id != Auth::id()) {
            Response::forbidden('Access denied');
        }

        $comments = $this->commentModel->getByTaskId($taskId);
        
        Response::success(['comments' => $comments]);
    }

    public function create($taskId) {
        Auth::requireAuth();
        
        $task = $this->taskModel->getById($taskId);
        
        if (!$task) {
            Response::notFound('Task not found');
        }

        // Клиент может комментировать только свои задачи
        if (Auth::isClient() && $task->user_id != Auth::id()) {
            Response::forbidden('Access denied');
        }

        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['comment'])) {
            Response::error('Comment text is required');
        }

        $commentId = $this->commentModel->create($taskId, Auth::id(), $data['comment']);
        
        if ($commentId) {
            Response::success(['comment_id' => $commentId], 'Comment added successfully');
        } else {
            Response::error('Failed to add comment');
        }
    }

    public function delete($taskId, $commentId) {
        Auth::requireAdmin();
        
        $result = $this->commentModel->delete($commentId);
        
        if ($result) {
            Response::success([], 'Comment deleted successfully');
        } else {
            Response::error('Failed to delete comment');
        }
    }
}

