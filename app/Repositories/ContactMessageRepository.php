<?php

declare(strict_types=1);

namespace App\Repositories;

class ContactMessageRepository
{
    public function findPaginated(?string $status = null, int $page = 1, int $perPage = 15): array
    {
        $offset = max(0, ($page - 1) * $perPage);
        $where = [];
        $params = [];

        if (!empty($status)) {
            $where[] = 'status = :status';
            $params['status'] = $status;
        }

        $whereSql = empty($where) ? '' : 'WHERE ' . implode(' AND ', $where);

        $countSql = "SELECT COUNT(*) as total FROM contact_messages {$whereSql}";
        $count = (int)(Database::queryOne($countSql, $params)['total'] ?? 0);

        $sql = "SELECT * FROM contact_messages {$whereSql} ORDER BY created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = Database::query($sql, $params);

        return [
            'data' => $data,
            'total' => $count,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int)ceil($count / $perPage),
        ];
    }

    public function findById(int $id): ?array
    {
        return Database::queryOne('SELECT * FROM contact_messages WHERE id = :id LIMIT 1', ['id' => $id]);
    }

    public function countUnread(): int
    {
        $res = Database::queryOne("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
        return (int)($res['count'] ?? 0);
    }

    public function create(array $data): int
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO contact_messages (name, email, phone, subject, message, status, ip_hash, created_at, updated_at)
                VALUES (:name, :email, :phone, :subject, :message, :status, :ip_hash, :created_at, :updated_at)';
        Database::execute($sql, [
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'status' => 'new',
            'ip_hash' => $data['ip_hash'] ?? null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        return (int)Database::lastInsertId();
    }

    public function updateStatus(int $id, string $status): void
    {
        $now = date('Y-m-d H:i:s');
        Database::execute(
            'UPDATE contact_messages SET status = :status, updated_at = :now WHERE id = :id',
            ['status' => $status, 'now' => $now, 'id' => $id]
        );
    }

    public function delete(int $id): void
    {
        Database::execute('DELETE FROM contact_messages WHERE id = :id', ['id' => $id]);
    }
}
