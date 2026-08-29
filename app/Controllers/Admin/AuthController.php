<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\SiteSettingRepository;
use App\Services\AuthService;
use Throwable;

class AuthController
{
    private AuthService $authService;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->authService = new AuthService();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function login(): void
    {
        if ($this->authService->check()) {
            header('Location: /admin');
            exit;
        }

        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/login', [
            'meta_title' => 'Login Administrator | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'settings' => $settings,
        ], layout: null);
    }

    public function processLogin(): void
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        try {
            $this->authService->login($email, $password, $ip);
            Session::flash('success', 'Selamat datang kembali di panel administrator!');
            header('Location: /admin');
            exit;
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
            header('Location: /admin/login');
            exit;
        }
    }

    public function logout(): void
    {
        $this->authService->logout();
        Session::flash('success', 'Anda telah berhasil keluar.');
        header('Location: /admin/login');
        exit;
    }
}
