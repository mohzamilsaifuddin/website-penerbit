<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Security;
use App\Helpers\Session;
use App\Repositories\AuditLogRepository;
use App\Repositories\LoginAttemptRepository;
use App\Repositories\UserRepository;
use RuntimeException;

class AuthService
{
    private UserRepository $userRepo;
    private LoginAttemptRepository $loginAttemptRepo;
    private AuditLogRepository $auditRepo;

    public function __construct()
    {
        $this->userRepo = new UserRepository();
        $this->loginAttemptRepo = new LoginAttemptRepository();
        $this->auditRepo = new AuditLogRepository();
    }

    /**
     * Authenticate admin user with rate limiting and secure session regeneration
     */
    public function login(string $email, string $password, string $ip): array
    {
        $email = trim(strtolower($email));
        $identityHash = Security::hashIdentity($email . '_' . $ip);

        // Rate limiting check (max 5 failed attempts in 15 mins)
        $failures = $this->loginAttemptRepo->countRecentFailures($identityHash, 15);
        if ($failures >= 5) {
            throw new RuntimeException('Terlalu banyak percobaan login yang gagal. Silakan coba lagi setelah 15 menit.');
        }

        $user = $this->userRepo->findByEmail($email);

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $this->loginAttemptRepo->recordAttempt($identityHash, false);
            throw new RuntimeException('Email atau kata sandi tidak sesuai.');
        }

        if ((int)$user['is_active'] !== 1) {
            $this->loginAttemptRepo->recordAttempt($identityHash, false);
            throw new RuntimeException('Akun Anda dinonaktifkan. Hubungi administrator.');
        }

        // Success: record attempt & regenerate session
        $this->loginAttemptRepo->recordAttempt($identityHash, true);
        $this->loginAttemptRepo->clearFailures($identityHash);
        $this->userRepo->updateLastLogin((int)$user['id']);

        Session::regenerate();
        Session::set('auth_user', [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ]);

        $this->auditRepo->log((int)$user['id'], 'login', 'users', (int)$user['id'], ['ip' => $ip]);

        return $user;
    }

    /**
     * Check if user is logged in
     */
    public function check(): bool
    {
        return Session::has('auth_user');
    }

    /**
     * Get current logged-in user data
     */
    public function user(): ?array
    {
        return Session::get('auth_user');
    }

    /**
     * Logout and destroy session securely
     */
    public function logout(): void
    {
        $user = $this->user();
        if ($user) {
            $this->auditRepo->log((int)$user['id'], 'logout', 'users', (int)$user['id']);
        }
        Session::destroy();
    }
}
