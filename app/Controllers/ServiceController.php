<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Repositories\PackageRepository;
use App\Repositories\SiteSettingRepository;
use App\Repositories\StepRepository;

class ServiceController
{
    public function index(): void
    {
        $packageRepo = new PackageRepository();
        $stepRepo = new StepRepository();
        $settingRepo = new SiteSettingRepository();

        $packages = $packageRepo->allActive();
        $steps = $stepRepo->allActive();
        $settings = $settingRepo->getAllAsMap();

        echo View::render('public/services', [
            'meta_title' => 'Layanan & Paket Penerbitan Buku Ber-ISBN | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'meta_description' => 'Pilihan paket penerbitan buku ajar, monograf, buku umum, dan pengurusan ISBN & HKI resmi.',
            'packages' => $packages,
            'steps' => $steps,
            'settings' => $settings,
            'currentPage' => 'layanan'
        ]);
    }
}
