<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\SiteSettingRepository;
use App\Repositories\StepRepository;
use Throwable;

class StepController
{
    private StepRepository $stepRepo;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->stepRepo = new StepRepository();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $steps = $this->stepRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/steps/index', [
            'meta_title' => 'Kelola Alur Prosedur Penerbitan | Panel Admin',
            'steps' => $steps,
            'settings' => $settings,
            'currentPage' => 'steps'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $title = trim($_POST['title'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            if (empty($title) || empty($desc)) {
                throw new \RuntimeException('Judul dan deskripsi langkah wajib diisi.');
            }

            $this->stepRepo->create([
                'title' => $title,
                'description' => $desc,
                'icon_key' => trim($_POST['icon_key'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Langkah prosedur berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/prosedur');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $title = trim($_POST['title'] ?? '');
            $desc = trim($_POST['description'] ?? '');

            if (empty($title) || empty($desc)) {
                throw new \RuntimeException('Judul dan deskripsi langkah wajib diisi.');
            }

            $this->stepRepo->update($id, [
                'title' => $title,
                'description' => $desc,
                'icon_key' => trim($_POST['icon_key'] ?? '') ?: null,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'Langkah prosedur berhasil diperbarui!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/prosedur');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $this->stepRepo->delete($id);
            Session::flash('success', 'Langkah prosedur berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/prosedur');
        exit;
    }
}
