<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\PartnerRepository;
use App\Repositories\SiteSettingRepository;
use App\Services\UploadService;
use Throwable;

class PartnerController
{
    private PartnerRepository $partnerRepo;
    private UploadService $uploadService;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->partnerRepo = new PartnerRepository();
        $this->uploadService = new UploadService();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $partners = $this->partnerRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/partners/index', [
            'meta_title' => 'Kelola Mitra & Institusi | Panel Admin',
            'partners' => $partners,
            'settings' => $settings,
            'currentPage' => 'partners'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama mitra wajib diisi.');
            }

            if (empty($_FILES['logo']['tmp_name'])) {
                throw new \RuntimeException('Logo mitra wajib diunggah.');
            }

            $logoPath = $this->uploadService->uploadImage($_FILES['logo'], 'partners');

            $this->partnerRepo->create([
                'name' => $name,
                'logo_path' => $logoPath,
                'website_url' => trim($_POST['website_url'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Mitra baru berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/mitra');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $existing = $this->partnerRepo->findById($id);
            if (!$existing) {
                throw new \RuntimeException('Mitra tidak ditemukan.');
            }

            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama mitra wajib diisi.');
            }

            $logoPath = $existing['logo_path'];
            if (!empty($_FILES['logo']['tmp_name'])) {
                $newLogo = $this->uploadService->uploadImage($_FILES['logo'], 'partners');
                if (!empty($existing['logo_path'])) {
                    $this->uploadService->deleteFile($existing['logo_path']);
                }
                $logoPath = $newLogo;
            }

            $this->partnerRepo->update($id, [
                'name' => $name,
                'logo_path' => $logoPath,
                'website_url' => trim($_POST['website_url'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Data mitra berhasil diperbarui!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/mitra');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $existing = $this->partnerRepo->findById($id);
            if ($existing && !empty($existing['logo_path'])) {
                $this->uploadService->deleteFile($existing['logo_path']);
            }

            $this->partnerRepo->delete($id);
            Session::flash('success', 'Mitra berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/mitra');
        exit;
    }
}
