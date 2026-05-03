<?php

class User
{
    public static function findById(int $id): ?array
    {
        $row = DB::fetch("SELECT id, name, email, created_at FROM users WHERE id = :id LIMIT 1", ['id' => $id]);
        if (!$row) {
            return null;
        }
        $row['id'] = (int)$row['id'];
        return $row;
    }

    public static function findByEmail(string $email): ?array
    {
        $row = DB::fetch(
            "SELECT id, name, email, password_hash, created_at FROM users WHERE email = :email LIMIT 1",
            ['email' => $email]
        );
        if (!$row) {
            return null;
        }
        $row['id'] = (int)$row['id'];
        return $row;
    }

    public static function create(string $name, string $email, string $passwordPlain): int
    {
        $hash = password_hash($passwordPlain, PASSWORD_BCRYPT);
        DB::query(
            "INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)",
            ['name' => $name, 'email' => $email, 'hash' => $hash]
        );
        return (int)DB::lastInsertId();
    }

    public static function updateProfile(int $userId, string $name, string $email): void
    {
        DB::query(
            "UPDATE users SET name = :name, email = :email WHERE id = :id",
            ['name' => $name, 'email' => $email, 'id' => $userId]
        );
    }
}

