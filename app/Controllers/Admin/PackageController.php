<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Format;
use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\PackageRepository;
use App\Repositories\SiteSettingRepository;
use Throwable;

class PackageController
{
    private PackageRepository $packageRepo;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->packageRepo = new PackageRepository();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $packages = $this->packageRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/packages/index', [
            'meta_title' => 'Kelola Paket Penerbitan | Panel Admin',
            'packages' => $packages,
            'settings' => $settings,
            'currentPage' => 'packages'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama paket wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);
            $featuresRaw = $_POST['features_raw'] ?? '';
            $featuresArray = array_values(array_filter(array_map('trim', explode("\n", (string)$featuresRaw))));

            $this->packageRepo->create([
                'name' => $name,
                'slug' => $slug,
                'short_description' => trim($_POST['short_description'] ?? '') ?: null,
                'price' => (float)($_POST['price'] ?? 0),
                'features_json' => $featuresArray,
                'badge_text' => trim($_POST['badge_text'] ?? '') ?: null,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Paket penerbitan berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/paket');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $name = trim($_POST['name'] ?? '');
            if (empty($name)) {
                throw new \RuntimeException('Nama paket wajib diisi.');
            }

            $slug = !empty($_POST['slug']) ? Format::slugify($_POST['slug']) : Format::slugify($name);
            $featuresRaw = $_POST['features_raw'] ?? '';
            $featuresArray = array_values(array_filter(array_map('trim', explode("\n", (string)$featuresRaw))));

            $this->packageRepo->update($id, [
                'name' => $name,
                'slug' => $slug,
                'short_description' => trim($_POST['short_description'] ?? '') ?: null,
                'price' => (float)($_POST['price'] ?? 0),
                'features_json' => $featuresArray,
                'badge_text' => trim($_POST['badge_text'] ?? '') ?: null,
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Paket penerbitan berhasil diperbarui!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/paket');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $this->packageRepo->delete($id);
            Session::flash('success', 'Paket berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/paket');
        exit;
    }
}
