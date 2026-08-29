<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\CategoryRepository;
use App\Repositories\SiteSettingRepository;
use Throwable;

class CategoryController
{
    private CategoryRepository $catRepo;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->catRepo = new CategoryRepository();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $categories = $this->catRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/categories/index', [
            'meta_title' => 'Kelola Kategori Buku | Panel Admin',
            'categories' => $categories,
            'settings' => $settings,
            'currentPage' => 'categories'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama kategori wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);

            $this->catRepo->create([
                'name' => $name,
                'slug' => $slug,
                'description' => trim($_POST['description'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ]);

            Session::flash('success', 'Kategori baru berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/kategori');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama kategori wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);

            $this->catRepo->update($id, [
                'name' => $name,
                'slug' => $slug,
                'description' => trim($_POST['description'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ]);

            Session::flash('success', 'Perubahan kategori berhasil disimpan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/kategori');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            if ($this->catRepo->isUsedByBooks($id)) {
                throw new \RuntimeException('Kategori tidak dapat dihapus karena masih digunakan oleh buku. Silakan pindahkan atau ubah kategori buku terlebih dahulu.');
            }

            $this->catRepo->delete($id);
            Session::flash('success', 'Kategori berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/kategori');
        exit;
    }
}
