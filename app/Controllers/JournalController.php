<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Repositories\JournalRepository;
use App\Repositories\SiteSettingRepository;

class JournalController
{
    public function index(): void
    {
        $journalRepo = new JournalRepository();
        $settingRepo = new SiteSettingRepository();

        $journals = $journalRepo->allActive();
        $settings = $settingRepo->getAllAsMap();

        echo View::render('public/journals', [
            'meta_title' => 'Jurnal Ilmiah Berkala & Peer-Reviewed | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'meta_description' => 'Daftar jurnal ilmiah berkala di bidang pendidikan, informatika, dan manajemen terbitan mitra resmi.',
            'journals' => $journals,
            'settings' => $settings,
            'currentPage' => 'jurnal'
        ]);
    }
}
