<?php
namespace App\Models;

use App\Controllers\Database;

class Task {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function create($userId, $title, $description) {
        $sql = "INSERT INTO tasks (user_id, title, description, status_id) VALUES (?, ?, ?, ?)";
        $result = $this->db->execute($sql, [$userId, $title, $description, 1]); // Статус ToDo по умолчанию
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function update($taskId, $statusId, $title, $description) {
        $sql = "UPDATE tasks SET status_id = ?, title = ?, description = ? WHERE id = ?";
        return $this->db->execute($sql, [$statusId, $title, $description, $taskId]);
    }

    public function updateStatus($taskId, $statusId) {
        $sql = "UPDATE tasks SET status_id = ? WHERE id = ?";
        return $this->db->execute($sql, [$statusId, $taskId]);
    }

    public function getAll($filters = [], $orderBy = 'created_at', $orderDir = 'DESC') {
        $sql = "SELECT t.*, s.name as status_name, u.username
                FROM tasks t
                LEFT JOIN statuses s ON t.status_id = s.id
                LEFT JOIN users u ON t.user_id = u.id
                WHERE 1=1";
        $params = [];

        if (!empty($filters['status_id'])) {
            $sql .= " AND t.status_id = ?";
            $params[] = $filters['status_id'];
        }

        if (!empty($filters['user_id'])) {
            $sql .= " AND t.user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (!empty($filters['search'])) {
            $sql .= " AND (t.title LIKE ? OR t.description LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }

        $allowedOrderBy = ['id', 'created_at', 'updated_at', 'status_id', 'title'];
        if (!in_array($orderBy, $allowedOrderBy)) {
            $orderBy = 'created_at';
        }

        $orderDir = strtoupper($orderDir) === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY t.$orderBy $orderDir";

        return $this->db->query($sql, $params);
    }

    public function getById($taskId) {
        $sql = "SELECT t.*, s.name as status_name, u.username
                FROM tasks t
                LEFT JOIN statuses s ON t.status_id = s.id
                LEFT JOIN users u ON t.user_id = u.id
                WHERE t.id = ?";
        return $this->db->queryOne($sql, [$taskId]);
    }

    public function getByUserId($userId, $filters = [], $orderBy = 'created_at', $orderDir = 'DESC') {
        $filters['user_id'] = $userId;
        return $this->getAll($filters, $orderBy, $orderDir);
    }

    public function delete($taskId) {
        $sql = "DELETE FROM tasks WHERE id = ?";
        return $this->db->execute($sql, [$taskId]);
    }
}