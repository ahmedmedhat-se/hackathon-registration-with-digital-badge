<?php

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            $this->redirectByRole();
            return;
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function showRegister(): void
    {
        if (Auth::check()) {
            $this->redirectByRole();
            return;
        }
        require __DIR__ . '/../views/auth/register.php';
    }

    public function login(): void
    {
        Csrf::verify();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $this->backWithError('Email and password are required.');
            return;
        }

        $user = User::findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->backWithError('Invalid credentials.');
            return;
        }

        Auth::login($user);
        $this->redirectByRole();
    }

    public function register(): void
    {
        Csrf::verify();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        if ($name === '' || $email === '' || $password === '') {
            $this->backWithError('All fields are required.', '/register');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->backWithError('Invalid email address.', '/register');
            return;
        }

        if (strlen($password) < 6) {
            $this->backWithError('Password must be at least 6 characters.', '/register');
            return;
        }

        if ($password !== $confirm) {
            $this->backWithError('Passwords do not match.', '/register');
            return;
        }

        if (User::emailExists($email)) {
            $this->backWithError('Email is already registered.', '/register');
            return;
        }

        User::create($name, $email, $password, 'participant');
        $_SESSION['flash_success'] = 'Account created. Please log in.';
        header('Location: /login');
        exit;
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: /login');
        exit;
    }

    private function redirectByRole(): void
    {
        if (Auth::role() === 'admin') {
            header('Location: /admin/dashboard');
        } else {
            header('Location: /events');
        }
        exit;
    }

    private function backWithError(string $message, string $path = '/login'): void
    {
        $_SESSION['flash_error'] = $message;
        $_SESSION['old_email'] = $_POST['email'] ?? '';
        header('Location: ' . $path);
        exit;
    }
}