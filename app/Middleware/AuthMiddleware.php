<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Helpers\Session;

class AuthMiddleware
{
    public static function handle(): void
    {
        Session::start();
        if (!Session::has('auth_user')) {
            Session::flash('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
            header('Location: /admin/login');
            exit;
        }
    }
}
