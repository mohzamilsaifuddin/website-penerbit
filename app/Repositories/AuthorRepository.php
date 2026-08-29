<?php

declare(strict_types=1);

namespace App\Repositories;

class AuthorRepository
{
    public function all(): array
    {
        $sql = 'SELECT a.*, (SELECT COUNT(*) FROM book_authors ba JOIN books b ON b.id = ba.book_id WHERE ba.author_id = a.id AND b.deleted_at IS NULL) as books_count
                FROM authors a
                ORDER BY a.name ASC';
        return Database::query($sql);
    }

    public function findById(int $id): ?array
    {
        $sql = 'SELECT * FROM authors WHERE id = :id LIMIT 1';
        return Database::queryOne($sql, ['id' => $id]);
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = 'SELECT * FROM authors WHERE slug = :slug LIMIT 1';
        return Database::queryOne($sql, ['slug' => $slug]);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO authors (name, slug, bio, photo_path, created_at, updated_at)
                VALUES (:name, :slug, :bio, :photo_path, :created_at, :updated_at)';
        Database::execute($sql, [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'bio' => $data['bio'] ?? null,
            'photo_path' => $data['photo_path'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return (int)Database::lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'UPDATE authors 
                SET name = :name, slug = :slug, bio = :bio, photo_path = :photo_path, updated_at = :updated_at
                WHERE id = :id';
        Database::execute($sql, [
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'bio' => $data['bio'] ?? null,
            'photo_path' => $data['photo_path'] ?? null,
            'updated_at' => $now,
        ]);
    }

    public function delete(int $id): void
    {
        $sql = 'DELETE FROM authors WHERE id = :id';
        Database::execute($sql, ['id' => $id]);
    }

    public function isAttachedToBooks(int $id): bool
    {
        $sql = 'SELECT COUNT(*) as count FROM book_authors ba JOIN books b ON b.id = ba.book_id WHERE ba.author_id = :id AND b.deleted_at IS NULL';
        $res = Database::queryOne($sql, ['id' => $id]);
        return ($res['count'] ?? 0) > 0;
    }
}
