<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\AuditLogRepository;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\Database;
use App\Repositories\JournalRepository;
use App\Repositories\PackageRepository;
use App\Repositories\SiteSettingRepository;

class DashboardController
{
    public function index(): void
    {
        $bookRepo = new BookRepository();
        $catRepo = new CategoryRepository();
        $messageRepo = new ContactMessageRepository();
        $packageRepo = new PackageRepository();
        $journalRepo = new JournalRepository();
        $auditRepo = new AuditLogRepository();
        $settingRepo = new SiteSettingRepository();

        $totalBooks = (int)(Database::queryOne('SELECT COUNT(*) as c FROM books WHERE deleted_at IS NULL')['c'] ?? 0);
        $publishedBooks = (int)(Database::queryOne('SELECT COUNT(*) as c FROM books WHERE status = "published" AND deleted_at IS NULL')['c'] ?? 0);
        $totalCategories = count($catRepo->all());
        $unreadMessages = $messageRepo->countUnread();
        $totalJournals = count($journalRepo->all());
        $totalPackages = count($packageRepo->all());

        $recentBooks = $bookRepo->findPaginated(status: null, perPage: 5)['data'];
        $recentMessages = $messageRepo->findPaginated(perPage: 5)['data'];
        $recentAudits = $auditRepo->getRecent(6);
        $settings = $settingRepo->getAllAsMap();

        echo View::render('admin/dashboard', [
            'meta_title' => 'Dashboard Utama | Panel Admin',
            'user' => Session::get('auth_user'),
            'stats' => [
                'total_books' => $totalBooks,
                'published_books' => $publishedBooks,
                'total_categories' => $totalCategories,
                'unread_messages' => $unreadMessages,
                'total_journals' => $totalJournals,
                'total_packages' => $totalPackages,
            ],
            'recentBooks' => $recentBooks,
            'recentMessages' => $recentMessages,
            'recentAudits' => $recentAudits,
            'settings' => $settings,
            'currentPage' => 'dashboard'
        ], layout: 'layouts/admin');
    }
}
