<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\SiteSettingRepository;
use App\Services\ContactService;
use Throwable;

class ContactController
{
    private SiteSettingRepository $settingRepo;
    private ContactService $contactService;

    public function __construct()
    {
        $this->settingRepo = new SiteSettingRepository();
        $this->contactService = new ContactService();
    }

    public function index(): void
    {
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('public/contact', [
            'meta_title' => 'Hubungi Kami & Konsultasi Naskah | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'meta_description' => 'Hubungi redaksi penerbit untuk konsultasi naskah, penerbitan buku ajar, atau kerja sama kelembagaan.',
            'settings' => $settings,
            'currentPage' => 'kontak'
        ]);
    }

    public function submit(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        try {
            $this->contactService->sendMessage($_POST, $ip);
            Session::flash('success', 'Terima kasih! Pesan Anda telah kami terima. Tim redaksi kami akan segera menghubungi Anda.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
            Session::flash('old_input', $_POST);
        }

        header('Location: /kontak');
        exit;
    }
}
