<?php

declare(strict_types=1);

namespace App\Repositories;

class UserRepository
{
    public function findByEmail(string $email): ?array
    {
        $sql = 'SELECT * FROM users WHERE email = :email AND deleted_at IS NULL LIMIT 1';
        return Database::queryOne($sql, ['email' => $email]);
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT * FROM users WHERE id = :id AND deleted_at IS NULL LIMIT 1';
        return Database::queryOne($sql, ['id' => $id]);
    }

    public function updateLastLogin(int $id): void
    {
        $sql = 'UPDATE users SET last_login_at = :now, updated_at = :now WHERE id = :id';
        Database::execute($sql, [
            'now' => date('Y-m-d H:i:s'),
            'id' => $id
        ]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $sql = 'UPDATE users SET password_hash = :hash, updated_at = :now WHERE id = :id';
        Database::execute($sql, [
            'hash' => $passwordHash,
            'now' => date('Y-m-d H:i:s'),
            'id' => $id
        ]);
    }
}
