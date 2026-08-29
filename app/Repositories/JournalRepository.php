<?php

declare(strict_types=1);

namespace App\Repositories;

class JournalRepository
{
    public function all(): array
    {
        $sql = 'SELECT * FROM journals ORDER BY sort_order ASC, id ASC';
        return Database::query($sql);
    }

    public function allActive(): array
    {
        $sql = 'SELECT * FROM journals WHERE is_active = 1 ORDER BY sort_order ASC, id ASC';
        return Database::query($sql);
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT * FROM journals WHERE id = :id LIMIT 1';
        return Database::queryOne($sql, ['id' => $id]);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO journals (
            name, slug, description, e_issn, p_issn, publication_period,
            scope_text, logo_path, external_url, is_active, sort_order,
            created_at, updated_at
        ) VALUES (
            :name, :slug, :description, :e_issn, :p_issn, :publication_period,
            :scope_text, :logo_path, :external_url, :is_active, :sort_order,
            :created_at, :updated_at
        )';

        Database::execute($sql, [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'e_issn' => $data['e_issn'] ?: null,
            'p_issn' => $data['p_issn'] ?: null,
            'publication_period' => $data['publication_period'] ?: null,
            'scope_text' => $data['scope_text'] ?: null,
            'logo_path' => $data['logo_path'] ?: null,
            'external_url' => $data['external_url'] ?: null,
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
        $sql = 'UPDATE journals SET
            name = :name,
            slug = :slug,
            description = :description,
            e_issn = :e_issn,
            p_issn = :p_issn,
            publication_period = :publication_period,
            scope_text = :scope_text,
            logo_path = :logo_path,
            external_url = :external_url,
            is_active = :is_active,
            sort_order = :sort_order,
            updated_at = :updated_at
            WHERE id = :id';

        Database::execute($sql, [
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'e_issn' => $data['e_issn'] ?: null,
            'p_issn' => $data['p_issn'] ?: null,
            'publication_period' => $data['publication_period'] ?: null,
            'scope_text' => $data['scope_text'] ?: null,
            'logo_path' => $data['logo_path'] ?: null,
            'external_url' => $data['external_url'] ?: null,
            'is_active' => (int)($data['is_active'] ?? 1),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'updated_at' => $now,
        ]);
    }

    public function delete(int $id): void
    {
        Database::execute('DELETE FROM journals WHERE id = :id', ['id' => $id]);
    }
}
