<?php
namespace App\Models;

use App\Controllers\Database;

class Comment {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function create($taskId, $userId, $comment) {
        $sql = "INSERT INTO comments (task_id, user_id, comment) VALUES (?, ?, ?)";
        $result = $this->db->execute($sql, [$taskId, $userId, $comment]);
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function getByTaskId($taskId) {
        $sql = "SELECT c.*, u.username, u.role 
                FROM comments c 
                LEFT JOIN users u ON c.user_id = u.id 
                WHERE c.task_id = ? 
                ORDER BY c.created_at ASC";
        return $this->db->query($sql, [$taskId]);
    }

    public function delete($commentId) {
        $sql = "DELETE FROM comments WHERE id = ?";
        return $this->db->execute($sql, [$commentId]);
    }
}

