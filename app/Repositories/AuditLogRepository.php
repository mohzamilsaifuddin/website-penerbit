<?php

declare(strict_types=1);

namespace App\Repositories;

class AuditLogRepository
{
    public function log(?int $userId, string $action, ?string $entityType = null, ?int $entityId = null, ?array $metadata = null): void
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO audit_logs (user_id, action, entity_type, entity_id, metadata_json, created_at)
                VALUES (:user_id, :action, :entity_type, :entity_id, :metadata_json, :created_at)';
        Database::execute($sql, [
            'user_id' => $userId,
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'metadata_json' => $metadata ? json_encode($metadata) : null,
            'created_at' => $now,
        ]);
    }

    public function getRecent(int $limit = 20): array
    {
        $sql = 'SELECT a.*, u.name as user_name, u.email as user_email
                FROM audit_logs a
                LEFT JOIN users u ON u.id = a.user_id
                ORDER BY a.created_at DESC
                LIMIT :limit';
        return Database::query($sql, ['limit' => $limit]);
    }
}
