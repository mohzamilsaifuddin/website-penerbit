<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Repositories\FaqRepository;
use App\Repositories\SiteSettingRepository;

class FaqController
{
    public function index(): void
    {
        $faqRepo = new FaqRepository();
        $settingRepo = new SiteSettingRepository();

        $faqs = $faqRepo->allActive();
        $settings = $settingRepo->getAllAsMap();

        echo View::render('public/faq', [
            'meta_title' => 'Tanya Jawab (FAQ) Penerbitan Buku & ISBN | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'meta_description' => 'Jawaban lengkap seputar legalitas ISBN, prosedur pengiriman naskah, royalti, dan proses cetak buku.',
            'faqs' => $faqs,
            'settings' => $settings,
            'currentPage' => 'faq'
        ]);
    }
}
