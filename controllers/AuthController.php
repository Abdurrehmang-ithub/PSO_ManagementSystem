<?php
// controllers/AuthController.php

require_once __DIR__ . '/../models/Admin.php';

class AuthController {
    public function showLoginForm() {
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $admin = new Admin();
        $user = $admin->login($username, $password);

        if ($user) {
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['company_name'] = $user['company_name'];
            redirect('/dashboard');
        } else {
            $error = "Invalid username or password.";
            require_once __DIR__ . '/../views/auth/login.php';
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        redirect('/login');
    }
}
?>
