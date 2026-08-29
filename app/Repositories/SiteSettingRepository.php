<?php

declare(strict_types=1);

namespace App\Repositories;

class SiteSettingRepository
{
    private static ?array $cachedSettings = null;

    public function getAllAsMap(): array
    {
        if (self::$cachedSettings !== null) {
            return self::$cachedSettings;
        }

        $rows = Database::query('SELECT setting_key, setting_value FROM site_settings');
        $map = [];
        foreach ($rows as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }

        self::$cachedSettings = $map;
        return $map;
    }

    public function get(string $key, ?string $default = null): ?string
    {
        $map = $this->getAllAsMap();
        return $map[$key] ?? $default;
    }

    public function set(string $key, ?string $value, string $type = 'string'): void
    {
        $now = date('Y-m-d H:i:s');
        $existing = Database::queryOne('SELECT id FROM site_settings WHERE setting_key = :k', ['k' => $key]);

        if ($existing) {
            $sql = 'UPDATE site_settings SET setting_value = :v, value_type = :t, updated_at = :now WHERE setting_key = :k';
            Database::execute($sql, ['v' => $value, 't' => $type, 'now' => $now, 'k' => $key]);
        } else {
            $sql = 'INSERT INTO site_settings (setting_key, setting_value, value_type, updated_at) VALUES (:k, :v, :t, :now)';
            Database::execute($sql, ['k' => $key, 'v' => $value, 't' => $type, 'now' => $now]);
        }

        self::$cachedSettings = null; // Clear cache
    }

    public function setMany(array $settings): void
    {
        foreach ($settings as $key => $value) {
            $this->set((string)$key, is_null($value) ? null : (string)$value);
        }
    }
}
