<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\Format;
use App\Helpers\View;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\SiteSettingRepository;

class BookController
{
    private BookRepository $bookRepo;
    private CategoryRepository $catRepo;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->bookRepo = new BookRepository();
        $this->catRepo = new CategoryRepository();
        $this->settingRepo = new SiteSettingRepository();
    }

    /**
     * Catalog listing with search, category filtering, and pagination
     */
    public function index(): void
    {
        $categorySlug = !empty($_GET['kategori']) ? trim($_GET['kategori']) : null;
        $search = !empty($_GET['q']) ? trim($_GET['q']) : null;
        $sortBy = !empty($_GET['urutan']) ? trim($_GET['urutan']) : 'newest';
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;

        $paginated = $this->bookRepo->findPaginated(
            status: 'published',
            categorySlug: $categorySlug,
            search: $search,
            page: $page,
            perPage: $perPage,
            sortBy: $sortBy
        );

        $categories = $this->catRepo->allActive();
        $settings = $this->settingRepo->getAllAsMap();

        $activeCategory = null;
        if ($categorySlug) {
            $activeCategory = $this->catRepo->findBySlug($categorySlug);
        }

        $pageTitle = 'Katalog Buku Terbitan';
        if ($activeCategory) {
            $pageTitle .= ' - Kategori ' . $activeCategory['name'];
        }
        if ($search) {
            $pageTitle .= ' - Pencarian "' . htmlspecialchars($search) . '"';
        }

        echo View::render('public/catalog', [
            'meta_title' => $pageTitle . ' | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'meta_description' => 'Jelajahi koleksi buku ajar, monograf ilmiah, dan karya sastra terbitan resmi Pustaka Cendekia Nusantara.',
            'books' => $paginated['data'],
            'pagination' => $paginated,
            'categories' => $categories,
            'selectedCategory' => $categorySlug,
            'activeCategory' => $activeCategory,
            'searchQuery' => $search,
            'sortBy' => $sortBy,
            'settings' => $settings,
            'currentPage' => 'katalog'
        ]);
    }

    /**
     * Book detail page by slug
     */
    public function show(string $slug): void
    {
        $book = $this->bookRepo->findBySlug($slug, true);
        if (!$book) {
            http_response_code(404);
            $settings = $this->settingRepo->getAllAsMap();
            echo View::render('public/404', [
                'meta_title' => 'Buku Tidak Ditemukan | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
                'settings' => $settings,
                'currentPage' => 'katalog'
            ]);
            return;
        }

        $relatedBooks = $this->bookRepo->findRelated((int)$book['id'], !empty($book['category_id']) ? (int)$book['category_id'] : null, 4);
        $settings = $this->settingRepo->getAllAsMap();

        // Build WhatsApp Order Link
        $waNumber = $settings['whatsapp'] ?? '6281234567890';
        $appUrl = rtrim($settings['app_url'] ?? 'http://localhost:8000', '/');
        $bookUrl = $appUrl . '/buku/' . $book['slug'];
        $waMessage = "Halo Tim Redaksi {$settings['site_name']}, saya tertarik untuk memesan buku berikut:\n\n"
                   . "Judul: *{$book['title']}*\n"
                   . "ISBN: " . ($book['isbn'] ?: '-') . "\n"
                   . "Harga: " . Format::rupiah($book['price']) . "\n"
                   . "Link: {$bookUrl}\n\n"
                   . "Mohon informasi ketersediaan stok dan prosedur pemesanannya. Terima kasih.";

        $whatsappUrl = Format::whatsappUrl($waNumber, $waMessage);

        echo View::render('public/book_detail', [
            'meta_title' => ($book['meta_title'] ?: $book['title']) . ' | ' . ($settings['site_name'] ?? 'Pustaka Cendekia Nusantara'),
            'meta_description' => $book['meta_description'] ?: Format::truncate(strip_tags($book['synopsis']), 160),
            'book' => $book,
            'relatedBooks' => $relatedBooks,
            'whatsappUrl' => $whatsappUrl,
            'settings' => $settings,
            'currentPage' => 'katalog'
        ]);
    }
}
