<?php

declare(strict_types=1);

namespace App\Repositories;

class PartnerRepository
{
    public function all(): array
    {
        return Database::query('SELECT * FROM partners ORDER BY sort_order ASC, id ASC');
    }

    public function allActive(): array
    {
        return Database::query('SELECT * FROM partners WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    }

    public function findById(int $id): ?array
    {
        return Database::queryOne('SELECT * FROM partners WHERE id = :id LIMIT 1', ['id' => $id]);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO partners (name, logo_path, website_url, is_active, sort_order, created_at, updated_at)
                VALUES (:name, :logo_path, :website_url, :is_active, :sort_order, :created_at, :updated_at)';
        Database::execute($sql, [
            'name' => $data['name'],
            'logo_path' => $data['logo_path'],
            'website_url' => $data['website_url'] ?: null,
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
        $sql = 'UPDATE partners SET
                name = :name, logo_path = :logo_path, website_url = :website_url,
                is_active = :is_active, sort_order = :sort_order, updated_at = :updated_at
                WHERE id = :id';
        Database::execute($sql, [
            'id' => $id,
            'name' => $data['name'],
            'logo_path' => $data['logo_path'],
            'website_url' => $data['website_url'] ?: null,
            'is_active' => (int)($data['is_active'] ?? 1),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'updated_at' => $now,
        ]);
    }

    public function delete(int $id): void
    {
        Database::execute('DELETE FROM partners WHERE id = :id', ['id' => $id]);
    }
}
