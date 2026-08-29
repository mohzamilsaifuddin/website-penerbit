<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\JournalRepository;
use App\Repositories\SiteSettingRepository;
use App\Services\UploadService;
use Throwable;

class JournalController
{
    private JournalRepository $journalRepo;
    private UploadService $uploadService;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->journalRepo = new JournalRepository();
        $this->uploadService = new UploadService();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $journals = $this->journalRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/journals/index', [
            'meta_title' => 'Kelola Jurnal Ilmiah | Panel Admin',
            'journals' => $journals,
            'settings' => $settings,
            'currentPage' => 'journals'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama jurnal wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);
            $logoPath = null;

            if (!empty($_FILES['logo']['tmp_name'])) {
                $logoPath = $this->uploadService->uploadImage($_FILES['logo'], 'journals');
            }

            $this->journalRepo->create([
                'name' => $name,
                'slug' => $slug,
                'description' => trim($_POST['description'] ?? ''),
                'e_issn' => trim($_POST['e_issn'] ?? '') ?: null,
                'p_issn' => trim($_POST['p_issn'] ?? '') ?: null,
                'publication_period' => trim($_POST['publication_period'] ?? '') ?: null,
                'scope_text' => trim($_POST['scope_text'] ?? '') ?: null,
                'logo_path' => $logoPath,
                'external_url' => trim($_POST['external_url'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Jurnal ilmiah berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/jurnal');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $existing = $this->journalRepo->findById($id);
            if (!$existing) {
                throw new \RuntimeException('Jurnal tidak ditemukan.');
            }

            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama jurnal wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);
            $logoPath = $existing['logo_path'];

            if (!empty($_FILES['logo']['tmp_name'])) {
                $newLogo = $this->uploadService->uploadImage($_FILES['logo'], 'journals');
                if (!empty($existing['logo_path'])) {
                    $this->uploadService->deleteFile($existing['logo_path']);
                }
                $logoPath = $newLogo;
            }

            $this->journalRepo->update($id, [
                'name' => $name,
                'slug' => $slug,
                'description' => trim($_POST['description'] ?? ''),
                'e_issn' => trim($_POST['e_issn'] ?? '') ?: null,
                'p_issn' => trim($_POST['p_issn'] ?? '') ?: null,
                'publication_period' => trim($_POST['publication_period'] ?? '') ?: null,
                'scope_text' => trim($_POST['scope_text'] ?? '') ?: null,
                'logo_path' => $logoPath,
                'external_url' => trim($_POST['external_url'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Data jurnal berhasil diperbarui!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/jurnal');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $existing = $this->journalRepo->findById($id);
            if ($existing && !empty($existing['logo_path'])) {
                $this->uploadService->deleteFile($existing['logo_path']);
            }

            $this->journalRepo->delete($id);
            Session::flash('success', 'Jurnal berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/jurnal');
        exit;
    }
}
