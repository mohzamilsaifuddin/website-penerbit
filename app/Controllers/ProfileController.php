<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Repositories\PartnerRepository;
use App\Repositories\SiteSettingRepository;

class ProfileController
{
    public function index(): void
    {
        $settingRepo = new SiteSettingRepository();
        $partnerRepo = new PartnerRepository();

        $settings = $settingRepo->getAllAsMap();
        $partners = $partnerRepo->allActive();

        echo View::render('public/profile', [
            'meta_title' => 'Profil & Legalitas Penerbit | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'meta_description' => 'Mengenal lebih dekat visi, misi, legalitas resmi Kemenkumham/IKAPI, dan sejarah Pustaka Cendekia Nusantara.',
            'settings' => $settings,
            'partners' => $partners,
            'currentPage' => 'profil'
        ]);
    }
}
