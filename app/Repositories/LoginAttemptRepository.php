<?php

declare(strict_types=1);

namespace App\Repositories;

class LoginAttemptRepository
{
    public function recordAttempt(string $identityHash, bool $wasSuccessful): void
    {
        $now = date('Y-m-d H:i:s');
        $sql = 'INSERT INTO login_attempts (identity_hash, attempted_at, was_successful) VALUES (:hash, :now, :succ)';
        Database::execute($sql, [
            'hash' => $identityHash,
            'now' => $now,
            'succ' => $wasSuccessful ? 1 : 0
        ]);
    }

    public function countRecentFailures(string $identityHash, int $withinMinutes = 15): int
    {
        $since = date('Y-m-d H:i:s', time() - ($withinMinutes * 60));
        $sql = 'SELECT COUNT(*) as count FROM login_attempts 
                WHERE identity_hash = :hash AND was_successful = 0 AND attempted_at >= :since';
        $res = Database::queryOne($sql, [
            'hash' => $identityHash,
            'since' => $since
        ]);
        return (int)($res['count'] ?? 0);
    }

    public function clearFailures(string $identityHash): void
    {
        $sql = 'DELETE FROM login_attempts WHERE identity_hash = :hash';
        Database::execute($sql, ['hash' => $identityHash]);
    }
}
