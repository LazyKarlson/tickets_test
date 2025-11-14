<?php
namespace App\Models;

use App\Controllers\Database;

class Status {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function getAll() {
        $sql = "SELECT * FROM statuses ORDER BY id";
        return $this->db->query($sql);
    }

    public function getById($id) {
        $sql = "SELECT * FROM statuses WHERE id = ?";
        return $this->db->queryOne($sql, [$id]);
    }

    public function create($name) {
        $sql = "INSERT INTO statuses (name) VALUES (?)";
        $result = $this->db->execute($sql, [$name]);
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function update($id, $name) {
        $sql = "UPDATE statuses SET name = ? WHERE id = ?";
        return $this->db->execute($sql, [$name, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM statuses WHERE id = ?";
        return $this->db->execute($sql, [$id]);
    }
}