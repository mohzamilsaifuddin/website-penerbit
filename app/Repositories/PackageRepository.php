<?php

declare(strict_types=1);

namespace App\Repositories;

class PackageRepository
{
    public function all(): array
    {
        $sql = 'SELECT * FROM publishing_packages ORDER BY sort_order ASC, id ASC';
        return Database::query($sql);
    }

    public function allActive(): array
    {
        $sql = 'SELECT * FROM publishing_packages WHERE is_active = 1 ORDER BY sort_order ASC, id ASC';
        return Database::query($sql);
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT * FROM publishing_packages WHERE id = :id LIMIT 1';
        return Database::queryOne($sql, ['id' => $id]);
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = 'SELECT * FROM publishing_packages WHERE slug = :slug AND is_active = 1 LIMIT 1';
        return Database::queryOne($sql, ['slug' => $slug]);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO publishing_packages (
            name, slug, short_description, price, features_json, badge_text,
            is_featured, is_active, sort_order, created_at, updated_at
        ) VALUES (
            :name, :slug, :short_description, :price, :features_json, :badge_text,
            :is_featured, :is_active, :sort_order, :created_at, :updated_at
        )';

        Database::execute($sql, [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'short_description' => $data['short_description'] ?? null,
            'price' => (float)($data['price'] ?? 0),
            'features_json' => is_array($data['features_json']) ? json_encode($data['features_json']) : $data['features_json'],
            'badge_text' => $data['badge_text'] ?: null,
            'is_featured' => (int)($data['is_featured'] ?? 0),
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
        $sql = 'UPDATE publishing_packages SET
            name = :name,
            slug = :slug,
            short_description = :short_description,
            price = :price,
            features_json = :features_json,
            badge_text = :badge_text,
            is_featured = :is_featured,
            is_active = :is_active,
            sort_order = :sort_order,
            updated_at = :updated_at
            WHERE id = :id';

        Database::execute($sql, [
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'short_description' => $data['short_description'] ?? null,
            'price' => (float)($data['price'] ?? 0),
            'features_json' => is_array($data['features_json']) ? json_encode($data['features_json']) : $data['features_json'],
            'badge_text' => $data['badge_text'] ?: null,
            'is_featured' => (int)($data['is_featured'] ?? 0),
            'is_active' => (int)($data['is_active'] ?? 1),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'updated_at' => $now,
        ]);
    }

    public function delete(int $id): void
    {
        Database::execute('DELETE FROM publishing_packages WHERE id = :id', ['id' => $id]);
    }
}
