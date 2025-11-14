<?php
namespace App\Models;

use App\Controllers\Database;

class User {
    private $db;

    public function __construct(Database $db) {
        $this->db = $db;
    }

    public function register($username, $password, $role = 'client') {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";
        $result = $this->db->execute($sql, [$username, $hashedPassword, $role]);
        if ($result) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function authenticate($username, $password) {
        $sql = "SELECT * FROM users WHERE username = ?";
        $user = $this->db->queryOne($sql, [$username]);
        if (!$user) return false;
        if (password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    public function getById($id) {
        $sql = "SELECT id, username, role, created_at FROM users WHERE id = ?";
        return $this->db->queryOne($sql, [$id]);
    }

    public function getByUsername($username) {
        $sql = "SELECT id, username, role, created_at FROM users WHERE username = ?";
        return $this->db->queryOne($sql, [$username]);
    }

    public function isAdmin($userId) {
        $user = $this->getById($userId);
        return $user && $user->role === 'admin';
    }
}