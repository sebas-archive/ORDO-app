<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/database.php';

class UserController
{
    private $userModel;

    public function __construct()
    {
        global $conn;
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
        $this->userModel = new User($conn);
    }

    public function profile(): void
    {
        $user  = $this->userModel->findById($_SESSION['user_id']);
        $error = $_SESSION['error']   ?? null;
        unset($_SESSION['error']);
        require_once __DIR__ . '/../views/profile.php';
    }

    public function update(array $data): void
    {
        $uid = $_SESSION['user_id'];

        // Validaciones básicas
        if (empty($data['name']) || empty($data['email'])) {
            $_SESSION['error'] = 'Nombre y email son obligatorios.';
            header('Location: /profile');
            exit;
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Email no válido.';
            header('Location: /profile');
            exit;
        }

        if ($this->userModel->emailExistsForOther($data['email'], $uid)) {
            $_SESSION['error'] = 'Ese email ya está en uso por otra cuenta.';
            header('Location: /profile');
            exit;
        }

        // Avatar: si subió archivo, lo procesamos; si pegó URL, la guardamos
        $avatar = $data['avatar_url'] ?? '';
        if (!empty($_FILES['avatar_file']['name'])) {
            $uploaded = $this->handleUpload($_FILES['avatar_file']);
            if ($uploaded) $avatar = $uploaded;
        }

        $this->userModel->updateProfile($uid, [
            'name'   => $data['name'],
            'email'  => $data['email'],
            'avatar' => $avatar,
            'bio'    => $data['bio'] ?? null,
        ]);

        // Cambio de contraseña (opcional)
        if (!empty($data['new_password'])) {
            if (empty($data['current_password']) ||
                !$this->userModel->verifyPassword($uid, $data['current_password'])) {
                $_SESSION['error'] = 'Contraseña actual incorrecta.';
                header('Location: /profile');
                exit;
            }
            if (strlen($data['new_password']) < 6) {
                $_SESSION['error'] = 'La nueva contraseña debe tener al menos 6 caracteres.';
                header('Location: /profile');
                exit;
            }
            $this->userModel->updatePassword($uid, $data['new_password']);
        }

        // Refresca la sesión
        $_SESSION['user_name']   = $data['name'];
        $_SESSION['user_avatar'] = $avatar ?: null;
        $_SESSION['user_avatar_loaded'] = true;
        $_SESSION['message']     = 'Perfil actualizado.';
        header('Location: /profile');
        exit;
    }

    private function handleUpload(array $file): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;

        $maxSize = 2 * 1024 * 1024; // 2 MB
        if ($file['size'] > $maxSize) {
            $_SESSION['error'] = 'La imagen no puede exceder 2MB.';
            return null;
        }

        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $mime    = mime_content_type($file['tmp_name']);
        if (!in_array($mime, $allowed, true)) {
            $_SESSION['error'] = 'Formato no permitido. Usa JPG, PNG, WEBP o GIF.';
            return null;
        }

        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $dir = __DIR__ . '/../../public/uploads';
        if (!is_dir($dir)) mkdir($dir, 0775, true);

        $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . strtolower($ext);
        $target   = $dir . '/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            return '/uploads/' . $filename;
        }
        return null;
    }
}
