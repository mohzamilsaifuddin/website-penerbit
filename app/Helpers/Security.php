<?php

declare(strict_types=1);

namespace App\Helpers;

/**
 * Security Helper Class
 */
class Security
{
    /**
     * Escape output for HTML (XSS prevention)
     */
    public static function e(?string $value): string
    {
        if ($value === null) {
            return '';
        }
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Generate CSRF Token and store in session
     */
    public static function generateCsrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Validate CSRF Token
     */
    public static function validateCsrfToken(?string $token): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }

        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Render hidden CSRF form input
     */
    public static function csrfField(): string
    {
        $token = self::generateCsrfToken();
        return '<input type="hidden" name="_csrf_token" value="' . self::e($token) . '">';
    }

    /**
     * Sanitize general string input
     */
    public static function sanitizeString(?string $input): string
    {
        if ($input === null) {
            return '';
        }
        return trim(strip_tags($input));
    }

    /**
     * Hash client IP address for privacy-compliant anti-spam / rate-limiting
     */
    public static function hashIp(string $ip, string $salt = 'publisher_ip_salt'): string
    {
        return hash('sha256', $ip . '_' . $salt);
    }

    /**
     * Hash user identity (e.g. email or username) for login attempt tracking
     */
    public static function hashIdentity(string $identity): string
    {
        return hash('sha256', strtolower(trim($identity)));
    }
}
