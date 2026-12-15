<?php

class User
{
    public static function findByEmail(string $email): ?array
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function find(int $id): ?array
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        return $user ?: null;
    }

    public static function create(string $name, string $email, string $password, string $role = 'participant'): int
    {
        $stmt = db()->prepare(
            'INSERT INTO users (name, email, password, role)
             VALUES (:name, :email, :password, :role)
             RETURNING id'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);
        return (int) $stmt->fetchColumn();
    }

    public static function emailExists(string $email): bool
    {
        return self::findByEmail($email) !== null;
    }
}