<?php

namespace App\Controllers;

use App\Models\User;
use PDOException;

class AuthController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    // Show Register Form
    public function showRegister(): void
    {
        $message = getFlash();
        require __DIR__ . '/../Views/auth/register.php';
    }

    // Handle Register
    public function register(): void
    {
        verifyCsrf();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (
            $name === '' ||
            strlen($name) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150 ||
            strlen($password) < 8 ||
            $password !== $confirmPassword
        ) {
            setFlash('error', 'Please check your registration information.');
            $this->redirect('register');
        }

        if ($this->user->findByEmail($email)) {
            setFlash('error', 'Email already exists.');
            $this->redirect('register');
        }

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        try {
            $this->user->create($name, $email, $hashedPassword);

            setFlash('success', 'Registration successful. Please login.');
            $this->redirect('login');
        } catch (PDOException $e) {
            setFlash('error', 'Registration failed. Please try again.');
            $this->redirect('register');
        }
    }

    // Show Login Form
    public function showLogin(): void
    {
        $message = getFlash();
        require __DIR__ . '/../Views/auth/login.php';
    }

    // Handle Login
    public function login(): void
    {
        verifyCsrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->user->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            setFlash('error', 'Invalid email or password.');
            $this->redirect('login');
        }

        // Prevent session fixation
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        setFlash('success', 'Welcome, ' . $user['name'] . '!');
        $this->redirect('students');
    }

    // Logout
    public function logout(): void
    {
        verifyCsrf();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: ?url=login');
        exit;
    }

    private function redirect(string $url): void
    {
        header('Location: ?url=' . $url);
        exit;
    }
}
