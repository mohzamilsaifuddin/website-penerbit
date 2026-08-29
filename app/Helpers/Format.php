<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Formatting Helper Class
 */
class Format
{
    /**
     * Format number as Indonesian Rupiah
     * Example: 73000 -> Rp73.000
     */
    public static function rupiah(float|int|string|null $amount): string
    {
        if ($amount === null || $amount === '') {
            return 'Rp0';
        }

        $numeric = (float)$amount;
        return 'Rp' . number_format($numeric, 0, ',', '.');
    }

    /**
     * Format WhatsApp phone number to international standard (without +)
     * e.g., 081234567890 -> 6281234567890
     */
    public static function whatsappNumber(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        // Remove non-numeric characters
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($cleaned, '0')) {
            $cleaned = '62' . substr($cleaned, 1);
        } elseif (str_starts_with($cleaned, '8')) {
            $cleaned = '62' . $cleaned;
        }

        return $cleaned;
    }

    /**
     * Build WhatsApp wa.me URL with pre-filled encoded text
     */
    public static function whatsappUrl(string $phone, string $message): string
    {
        $target = self::whatsappNumber($phone);
        if (empty($target)) {
            return '#';
        }

        return 'https://wa.me/' . $target . '?text=' . urlencode($message);
    }

    /**
     * Generate URL-friendly slug
     */
    public static function slugify(string $text): string
    {
        // Replace non-alphanumeric with hyphen
        $text = preg_replace('~[^\pL\d]+~u', '-', $text);
        // Transliterate
        $text = iconv('utf-8', 'us-ascii//TRANSLIT', (string)$text);
        // Remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', (string)$text);
        // Trim hyphens
        $text = trim((string)$text, '-');
        // Remove duplicate hyphens
        $text = preg_replace('~-+~', '-', (string)$text);
        // Lowercase
        $text = strtolower((string)$text);

        return empty($text) ? 'n-a-' . time() : $text;
    }

    /**
     * Format standard datetime to Indonesian formatted string
     * Example: 2026-01-10 09:00:00 -> 10 Januari 2026
     */
    public static function indonesianDate(?string $datetime, bool $withTime = false): string
    {
        if (empty($datetime)) {
            return '-';
        }

        $timestamp = strtotime($datetime);
        if (!$timestamp) {
            return '-';
        }

        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        $day = date('j', $timestamp);
        $month = $months[(int)date('n', $timestamp)] ?? date('F', $timestamp);
        $year = date('Y', $timestamp);

        if ($withTime) {
            $time = date('H:i', $timestamp);
            return "{$day} {$month} {$year}, {$time} WIB";
        }

        return "{$day} {$month} {$year}";
    }

    /**
     * Truncate text with ellipsis
     */
    public static function truncate(string $text, int $limit = 120, string $end = '...'): string
    {
        if (mb_strlen($text) <= $limit) {
            return $text;
        }

        return mb_substr($text, 0, $limit) . $end;
    }
}
