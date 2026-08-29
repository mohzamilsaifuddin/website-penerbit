<?php

declare(strict_types=1);

namespace App\Repositories;

class CategoryRepository
{
    public function all(): array
    {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM books b WHERE b.category_id = c.id AND b.deleted_at IS NULL) AS books_count
                FROM categories c
                ORDER BY c.name ASC';
        return Database::query($sql);
    }

    public function allActive(): array
    {
        $sql = 'SELECT c.*, (SELECT COUNT(*) FROM books b WHERE b.category_id = c.id AND b.status = "published" AND b.deleted_at IS NULL) AS books_count
                FROM categories c
                WHERE c.is_active = 1
                ORDER BY c.name ASC';
        return Database::query($sql);
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT * FROM categories WHERE id = :id LIMIT 1';
        return Database::queryOne($sql, ['id' => $id]);
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = 'SELECT * FROM categories WHERE slug = :slug LIMIT 1';
        return Database::queryOne($sql, ['slug' => $slug]);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO categories (name, slug, description, is_active, created_at, updated_at)
                VALUES (:name, :slug, :description, :is_active, :created_at, :updated_at)';
        Database::execute($sql, [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'is_active' => (int)($data['is_active'] ?? 1),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return (int)Database::lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'UPDATE categories 
                SET name = :name, slug = :slug, description = :description, is_active = :is_active, updated_at = :updated_at
                WHERE id = :id';
        Database::execute($sql, [
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'is_active' => (int)($data['is_active'] ?? 1),
            'updated_at' => $now,
        ]);
    }

    public function delete(int $id): void
    {
        $sql = 'DELETE FROM categories WHERE id = :id';
        Database::execute($sql, ['id' => $id]);
    }

    public function isUsedByBooks(int $id): bool
    {
        $sql = 'SELECT COUNT(*) as count FROM books WHERE category_id = :id AND deleted_at IS NULL';
        $res = Database::queryOne($sql, ['id' => $id]);
        return ($res['count'] ?? 0) > 0;
    }
}
