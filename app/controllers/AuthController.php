<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/database.php';

class AuthController
{
    private $userModel;

    public function __construct()
    {
        global $conn;
        $this->userModel = new User($conn);
    }

    public function showLogin(): void
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require_once __DIR__ . '/../views/login.php';
    }

    public function showRegister(): void
    {
        $error = $_SESSION['error'] ?? null;
        unset($_SESSION['error']);
        require_once __DIR__ . '/../views/register.php';
    }

    public function login(string $email, string $password): void
    {
        $user = $this->userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_avatar'] = $user['avatar'] ?? null;
            $_SESSION['user_avatar_loaded'] = true;
            header('Location: /dashboard');
            exit;
        }

        $_SESSION['error'] = 'Credenciales inválidas.';
        header('Location: /login');
        exit;
    }

    public function register(array $data): void
    {
        if (empty($data['name']) || empty($data['email']) || empty($data['password'])) {
            $_SESSION['error'] = 'Todos los campos son obligatorios.';
            header('Location: /register');
            exit;
        }

        if ($this->userModel->findByEmail($data['email'])) {
            $_SESSION['error'] = 'El email ya está registrado.';
            header('Location: /register');
            exit;
        }

        $this->userModel->create($data);
        $_SESSION['success'] = 'Registro exitoso. Inicia sesión.';
        header('Location: /login');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: /login');
        exit;
    }
}
