<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Singleton Database Connection & Query Executor
 */
class Database
{
    private static ?PDO $pdo = null;

    /**
     * Get active PDO instance
     */
    public static function getConnection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $config = require dirname(__DIR__, 2) . '/config/database.php';
        $default = $config['default'] ?? 'mysql';
        $connConfig = $config['connections'][$default] ?? null;

        if (!$connConfig) {
            throw new RuntimeException("Database configuration for '{$default}' not found.");
        }

        try {
            if ($connConfig['driver'] === 'sqlite') {
                $dbPath = $connConfig['database'];
                $dir = dirname($dbPath);
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $dsn = "sqlite:{$dbPath}";
                self::$pdo = new PDO($dsn, null, null, $connConfig['options'] ?? []);
                self::$pdo->exec('PRAGMA foreign_keys = ON;');
            } else {
                $dsn = sprintf(
                    'mysql:host=%s;port=%d;dbname=%s;charset=%s',
                    $connConfig['host'],
                    $connConfig['port'],
                    $connConfig['database'],
                    $connConfig['charset']
                );
                self::$pdo = new PDO(
                    $dsn,
                    $connConfig['username'],
                    $connConfig['password'],
                    $connConfig['options'] ?? []
                );
            }
        } catch (PDOException $e) {
            // Log securely without exposing sensitive credentials
            error_log('Database connection error: ' . $e->getMessage());
            throw new RuntimeException('Koneksi basis data gagal. Silakan periksa konfigurasi server.');
        }

        return self::$pdo;
    }

    /**
     * Run a prepared SELECT query and fetch all results
     */
    public static function query(string $sql, array $params = []): array
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Run a prepared SELECT query and fetch single row
     */
    public static function queryOne(string $sql, array $params = []): ?array
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result === false ? null : $result;
    }

    /**
     * Execute INSERT, UPDATE, DELETE query with params and return row count
     */
    public static function execute(string $sql, array $params = []): int
    {
        $stmt = self::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Get last inserted ID
     */
    public static function lastInsertId(): string
    {
        return self::getConnection()->lastInsertId();
    }

    /**
     * Run operations inside a Database Transaction
     */
    public static function transaction(callable $callback): mixed
    {
        $pdo = self::getConnection();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}
