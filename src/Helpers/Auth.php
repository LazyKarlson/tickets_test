<?php
namespace App\Helpers;

class Auth {
    public static function login($user) {
        // Поддержка как объектов, так и массивов
        if (is_object($user)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['role'] = $user->role;
        } else {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
        }
    }

    public static function logout() {
        session_unset();
        session_destroy();
    }

    public static function check() {
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        if (!self::check()) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role']
        ];
    }

    public static function id() {
        return $_SESSION['user_id'] ?? null;
    }

    public static function isAdmin() {
        return self::check() && $_SESSION['role'] === 'admin';
    }

    public static function isClient() {
        return self::check() && $_SESSION['role'] === 'client';
    }

    public static function requireAuth() {
        if (!self::check()) {
            Response::unauthorized('Authentication required');
        }
    }

    public static function requireAdmin() {
        self::requireAuth();
        if (!self::isAdmin()) {
            Response::forbidden('Admin access required');
        }
    }
}

