<?php
namespace App\Models;

use App\Controllers\Database;

class Tag {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM tags ORDER BY name";
        return $this->db->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM tags WHERE id = ?";
        return $this->db->queryOne($sql, [$id]);
    }

    public function create($name) {
        $sql = "INSERT INTO tags (name) VALUES (?)";
        $result = $this->db->execute($sql, [$name]);
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function update($id, $name) {
        $sql = "UPDATE tags SET name = ? WHERE id = ?";
        return $this->db->execute($sql, [$name, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM tags WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }

    public function getByTaskId($taskId) {
        $sql = "SELECT t.* FROM tags t
                INNER JOIN task_tags tt ON t.id = tt.tag_id
                WHERE tt.task_id = ?";
        return $this->db->query($sql, [$taskId]);
    }
}