<?php

declare(strict_types=1);

namespace App\Repositories;

class StepRepository
{
    public function all(): array
    {
        return Database::query('SELECT * FROM publishing_steps ORDER BY sort_order ASC, id ASC');
    }

    public function allActive(): array
    {
        return Database::query('SELECT * FROM publishing_steps WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    }

    public function findById(int $id): ?array
    {
        return Database::queryOne('SELECT * FROM publishing_steps WHERE id = :id LIMIT 1', ['id' => $id]);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO publishing_steps (title, description, icon_key, is_active, sort_order, created_at, updated_at)
                VALUES (:title, :description, :icon_key, :is_active, :sort_order, :created_at, :updated_at)';
        Database::execute($sql, [
            'title' => $data['title'],
            'description' => $data['description'],
            'icon_key' => $data['icon_key'] ?? null,
            'is_active' => (int)($data['is_active'] ?? 1),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return (int)Database::lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'UPDATE publishing_steps SET
                title = :title, description = :description, icon_key = :icon_key,
                is_active = :is_active, sort_order = :sort_order, updated_at = :updated_at
                WHERE id = :id';
        Database::execute($sql, [
            'id' => $id,
            'title' => $data['title'],
            'description' => $data['description'],
            'icon_key' => $data['icon_key'] ?? null,
            'is_active' => (int)($data['is_active'] ?? 1),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'updated_at' => $now,
        ]);
    }

    public function delete(int $id): void
    {
        Database::execute('DELETE FROM publishing_steps WHERE id = :id', ['id' => $id]);
    }
}
