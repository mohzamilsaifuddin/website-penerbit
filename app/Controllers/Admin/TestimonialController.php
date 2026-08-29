<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\SiteSettingRepository;
use App\Repositories\TestimonialRepository;
use App\Services\UploadService;
use Throwable;

class TestimonialController
{
    private TestimonialRepository $testiRepo;
    private UploadService $uploadService;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->testiRepo = new TestimonialRepository();
        $this->uploadService = new UploadService();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $testimonials = $this->testiRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/testimonials/index', [
            'meta_title' => 'Kelola Testimoni Penulis | Panel Admin',
            'testimonials' => $testimonials,
            'settings' => $settings,
            'currentPage' => 'testimonials'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $name = trim($_POST['person_name'] ?? '');
            $quote = trim($_POST['quote_text'] ?? '');

            if (empty($name) || empty($quote)) {
                throw new \RuntimeException('Nama dan isi testimoni wajib diisi.');
            }

            $photoPath = null;
            if (!empty($_FILES['photo']['tmp_name'])) {
                $photoPath = $this->uploadService->uploadImage($_FILES['photo'], 'testimonials');
            }

            $this->testiRepo->create([
                'person_name' => $name,
                'person_role' => trim($_POST['person_role'] ?? '') ?: null,
                'quote_text' => $quote,
                'photo_path' => $photoPath,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Testimoni berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/testimoni');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $existing = $this->testiRepo->findById($id);
            if (!$existing) {
                throw new \RuntimeException('Testimoni tidak ditemukan.');
            }

            $name = trim($_POST['person_name'] ?? '');
            $quote = trim($_POST['quote_text'] ?? '');

            if (empty($name) || empty($quote)) {
                throw new \RuntimeException('Nama dan isi testimoni wajib diisi.');
            }

            $photoPath = $existing['photo_path'];
            if (!empty($_FILES['photo']['tmp_name'])) {
                $newPhoto = $this->uploadService->uploadImage($_FILES['photo'], 'testimonials');
                if (!empty($existing['photo_path'])) {
                    $this->uploadService->deleteFile($existing['photo_path']);
                }
                $photoPath = $newPhoto;
            }

            $this->testiRepo->update($id, [
                'person_name' => $name,
                'person_role' => trim($_POST['person_role'] ?? '') ?: null,
                'quote_text' => $quote,
                'photo_path' => $photoPath,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Testimoni berhasil diperbarui!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/testimoni');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $existing = $this->testiRepo->findById($id);
            if ($existing && !empty($existing['photo_path'])) {
                $this->uploadService->deleteFile($existing['photo_path']);
            }

            $this->testiRepo->delete($id);
            Session::flash('success', 'Testimoni berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/testimoni');
        exit;
    }
}
