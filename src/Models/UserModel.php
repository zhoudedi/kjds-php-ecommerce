<?php
/**
 * User Model
 */

class UserModel
{
    public static function findByEmail(string $email): array|false
    {
        return DB::fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
    }

    public static function findById(int $id): array|false
    {
        return DB::fetchOne("SELECT id, username, email, role, avatar, created_at FROM users WHERE id = ?", [$id]);
    }

    public static function create(string $username, string $email, string $password): int
    {
        DB::query(
            "INSERT INTO users (username, email, password) VALUES (?, ?, ?)",
            [$username, $email, password_hash($password, PASSWORD_BCRYPT)]
        );
        return (int)DB::lastInsertId();
    }

    public static function emailExists(string $email): bool
    {
        $row = DB::fetchOne("SELECT id FROM users WHERE email = ?", [$email]);
        return (bool)$row;
    }

    public static function usernameExists(string $username): bool
    {
        $row = DB::fetchOne("SELECT id FROM users WHERE username = ?", [$username]);
        return (bool)$row;
    }

    public static function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }
}
