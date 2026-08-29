<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\ContactMessageRepository;
use App\Repositories\SiteSettingRepository;
use Throwable;

class MessageController
{
    private ContactMessageRepository $messageRepo;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->messageRepo = new ContactMessageRepository();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $status = $_GET['status'] ?? null;
        $page = max(1, (int)($_GET['page'] ?? 1));

        $paginated = $this->messageRepo->findPaginated(
            status: $status ?: null,
            page: $page,
            perPage: 15
        );

        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/messages/index', [
            'meta_title' => 'Kotak Masuk Pesan & Pertanyaan | Panel Admin',
            'messages' => $paginated['data'],
            'pagination' => $paginated,
            'selectedStatus' => $status,
            'settings' => $settings,
            'currentPage' => 'messages'
        ], layout: 'layouts/admin');
    }

    public function show(int $id): void
    {
        $message = $this->messageRepo->findById($id);
        if (!$message) {
            Session::flash('error', 'Pesan tidak ditemukan.');
            header('Location: /admin/pesan');
            exit;
        }

        // Auto mark as read if new
        if ($message['status'] === 'new') {
            $this->messageRepo->updateStatus($id, 'read');
            $message['status'] = 'read';
        }

        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/messages/show', [
            'meta_title' => 'Detail Pesan: ' . $message['subject'] . ' | Panel Admin',
            'message' => $message,
            'settings' => $settings,
            'currentPage' => 'messages'
        ], layout: 'layouts/admin');
    }

    public function updateStatus(int $id): void
    {
        $status = $_POST['status'] ?? 'read';
        if (in_array($status, ['new', 'read', 'archived'], true)) {
            $this->messageRepo->updateStatus($id, $status);
            Session::flash('success', 'Status pesan diperbarui.');
        }

        header('Location: /admin/pesan/' . $id);
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $this->messageRepo->delete($id);
            Session::flash('success', 'Pesan berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/pesan');
        exit;
    }
}
