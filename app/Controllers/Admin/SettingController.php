<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Services\SiteSettingService;
use Throwable;

class SettingController
{
    private SiteSettingService $settingService;

    public function __construct()
    {
        $this->settingService = new SiteSettingService();
    }

    public function index(): void
    {
        $settings = $this->settingService->getAll();

        echo View::render('admin/settings/index', [
            'meta_title' => 'Pengaturan Situs & SEO | Panel Admin',
            'settings' => $settings,
            'currentPage' => 'settings'
        ], layout: 'layouts/admin');
    }

    public function update(): void
    {
        $user = Session::get('auth_user');

        try {
            $data = [
                'site_name' => trim($_POST['site_name'] ?? ''),
                'tagline' => trim($_POST['tagline'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'whatsapp' => trim($_POST['whatsapp'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'address' => trim($_POST['address'] ?? ''),
                'instagram_url' => trim($_POST['instagram_url'] ?? '') ?: null,
                'tiktok_url' => trim($_POST['tiktok_url'] ?? '') ?: null,
                'hero_title' => trim($_POST['hero_title'] ?? ''),
                'hero_subtitle' => trim($_POST['hero_subtitle'] ?? ''),
                'default_meta_title' => trim($_POST['default_meta_title'] ?? ''),
                'default_meta_description' => trim($_POST['default_meta_description'] ?? ''),
                'about_summary' => trim($_POST['about_summary'] ?? ''),
                'vision_text' => trim($_POST['vision_text'] ?? ''),
                'mission_text' => trim($_POST['mission_text'] ?? ''),
                'legal_info' => trim($_POST['legal_info'] ?? ''),
            ];

            $this->settingService->updateSettings($data, $_FILES, (int)($user['id'] ?? 0));
            Session::flash('success', 'Pengaturan situs dan SEO berhasil disimpan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/pengaturan');
        exit;
    }
}
