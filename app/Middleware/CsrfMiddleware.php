<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Security;
use App\Helpers\Session;

class CsrfMiddleware
{
    public static function handle(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        if (in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
            $token = $_POST['_csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;
            if (!Security::validateCsrfToken($token)) {
                http_response_code(419);
                Session::flash('error', 'Token keamanan CSRF tidak valid atau sesi kadaluarsa. Silakan muat ulang halaman.');
                
                // If coming from referer, redirect back
                $referer = $_SERVER['HTTP_REFERER'] ?? '/';
                header('Location: ' . $referer);
                exit;
            }
        }
    }
}
