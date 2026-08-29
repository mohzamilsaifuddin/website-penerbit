<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\AuthorRepository;
use App\Repositories\SiteSettingRepository;
use App\Services\UploadService;
use Throwable;

class AuthorController
{
    private AuthorRepository $authorRepo;
    private UploadService $uploadService;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->authorRepo = new AuthorRepository();
        $this->uploadService = new UploadService();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $authors = $this->authorRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/authors/index', [
            'meta_title' => 'Kelola Penulis & Kontributor | Panel Admin',
            'authors' => $authors,
            'settings' => $settings,
            'currentPage' => 'authors'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama penulis wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);
            $photoPath = null;

            if (!empty($_FILES['photo']['tmp_name'])) {
                $photoPath = $this->uploadService->uploadImage($_FILES['photo'], 'authors');
            }

            $this->authorRepo->create([
                'name' => $name,
                'slug' => $slug,
                'bio' => trim($_POST['bio'] ?? '') ?: null,
                'photo_path' => $photoPath,
            ]);

            Session::flash('success', 'Penulis baru berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/penulis');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $existing = $this->authorRepo->findById($id);
            if (!$existing) {
                throw new \RuntimeException('Penulis tidak ditemukan.');
            }

            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama penulis wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);
            $photoPath = $existing['photo_path'];

            if (!empty($_FILES['photo']['tmp_name'])) {
                $newPhoto = $this->uploadService->uploadImage($_FILES['photo'], 'authors');
                if (!empty($existing['photo_path'])) {
                    $this->uploadService->deleteFile($existing['photo_path']);
                }
                $photoPath = $newPhoto;
            }

            $this->authorRepo->update($id, [
                'name' => $name,
                'slug' => $slug,
                'bio' => trim($_POST['bio'] ?? '') ?: null,
                'photo_path' => $photoPath,
            ]);

            Session::flash('success', 'Data penulis berhasil diperbarui!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/penulis');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            if ($this->authorRepo->isAttachedToBooks($id)) {
                throw new \RuntimeException('Penulis tidak dapat dihapus karena masih terhubung dengan buku terbitan.');
            }

            $existing = $this->authorRepo->findById($id);
            if ($existing && !empty($existing['photo_path'])) {
                $this->uploadService->deleteFile($existing['photo_path']);
            }

            $this->authorRepo->delete($id);
            Session::flash('success', 'Penulis berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/penulis');
        exit;
    }
}
