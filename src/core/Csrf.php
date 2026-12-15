<?php

class Csrf
{
    public static function token(): string
    {
        Auth::start();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . self::token() . '">';
    }

    public static function verify(): void
    {
        Auth::start();

        $submitted = $_POST['csrf_token'] ?? '';
        $expected = $_SESSION['csrf_token'] ?? '';

        if ($expected === '' || !hash_equals($expected, $submitted)) {
            http_response_code(403);
            echo '403 Invalid CSRF token';
            exit;
        }
    }
}