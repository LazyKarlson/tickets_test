<?php
namespace App\Controllers;

use App\Helpers\Auth;
use App\Helpers\Response;
use App\Models\User;

class AuthController {
    private $userModel;

    public function __construct(Database $db) {
        $this->userModel = new User($db);
    }

    public function register() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['username']) || empty($data['password'])) {
            Response::error('Username and password are required');
        }

        // Проверяем, существует ли пользователь
        $existingUser = $this->userModel->getByUsername($data['username']);
        if ($existingUser) {
            Response::error('Username already exists');
        }

        $userId = $this->userModel->register($data['username'], $data['password']);
        
        if ($userId) {
            Response::success(['user_id' => $userId], 'Registration successful');
        } else {
            Response::error('Registration failed');
        }
    }

    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['username']) || empty($data['password'])) {
            Response::error('Username and password are required');
        }

        $user = $this->userModel->authenticate($data['username'], $data['password']);

        if ($user) {
            Auth::login($user);
            Response::success([
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'role' => $user->role
                ]
            ], 'Login successful');
        } else {
            Response::error('Invalid credentials', 401);
        }
    }

    public function logout() {
        Auth::logout();
        Response::success([], 'Logout successful');
    }

    public function me() {
        Auth::requireAuth();
        $user = Auth::user();
        Response::success(['user' => $user]);
    }
}

