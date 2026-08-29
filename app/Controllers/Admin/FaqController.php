<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\FaqRepository;
use App\Repositories\SiteSettingRepository;
use Throwable;

class FaqController
{
    private FaqRepository $faqRepo;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->faqRepo = new FaqRepository();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $faqs = $this->faqRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/faqs/index', [
            'meta_title' => 'Kelola Tanya Jawab (FAQ) | Panel Admin',
            'faqs' => $faqs,
            'settings' => $settings,
            'currentPage' => 'faqs'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        try {
            $question = trim($_POST['question'] ?? '');
            $answer = trim($_POST['answer'] ?? '');

            if (empty($question) || empty($answer)) {
                throw new \RuntimeException('Pertanyaan dan jawaban wajib diisi.');
            }

            $this->faqRepo->create([
                'question' => $question,
                'answer' => $answer,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'FAQ baru berhasil ditambahkan!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/faq');
        exit;
    }

    public function update(int $id): void
    {
        try {
            $question = trim($_POST['question'] ?? '');
            $answer = trim($_POST['answer'] ?? '');

            if (empty($question) || empty($answer)) {
                throw new \RuntimeException('Pertanyaan dan jawaban wajib diisi.');
            }

            $this->faqRepo->update($id, [
                'question' => $question,
                'answer' => $answer,
                'is_active' => isset($_POST['is_active']) ? 1 : 0,
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
            ]);

            Session::flash('success', 'FAQ berhasil diperbarui!');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/faq');
        exit;
    }

    public function delete(int $id): void
    {
        try {
            $this->faqRepo->delete($id);
            Session::flash('success', 'FAQ berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/faq');
        exit;
    }
}
