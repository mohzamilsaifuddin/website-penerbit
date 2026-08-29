<?php

declare(strict_types=1);

namespace App\Repositories;

class TestimonialRepository
{
    public function all(): array
    {
        return Database::query('SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC');
    }

    public function allActive(): array
    {
        return Database::query('SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC');
    }

    public function findById(int $id): ?array
    {
        return Database::queryOne('SELECT * FROM testimonials WHERE id = :id LIMIT 1', ['id' => $id]);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO testimonials (person_name, person_role, quote_text, photo_path, is_active, sort_order, created_at, updated_at)
                VALUES (:person_name, :person_role, :quote_text, :photo_path, :is_active, :sort_order, :created_at, :updated_at)';
        Database::execute($sql, [
            'person_name' => $data['person_name'],
            'person_role' => $data['person_role'] ?? null,
            'quote_text' => $data['quote_text'],
            'photo_path' => $data['photo_path'] ?? null,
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
        $sql = 'UPDATE testimonials SET
                person_name = :person_name, person_role = :person_role, quote_text = :quote_text,
                photo_path = :photo_path, is_active = :is_active, sort_order = :sort_order, updated_at = :updated_at
                WHERE id = :id';
        Database::execute($sql, [
            'id' => $id,
            'person_name' => $data['person_name'],
            'person_role' => $data['person_role'] ?? null,
            'quote_text' => $data['quote_text'],
            'photo_path' => $data['photo_path'] ?? null,
            'is_active' => (int)($data['is_active'] ?? 1),
            'sort_order' => (int)($data['sort_order'] ?? 0),
            'updated_at' => $now,
        ]);
    }

    public function delete(int $id): void
    {
        Database::execute('DELETE FROM testimonials WHERE id = :id', ['id' => $id]);
    }
}
