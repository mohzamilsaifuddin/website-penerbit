<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Helpers\Session;
use App\Helpers\View;
use App\Repositories\AuthorRepository;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\SiteSettingRepository;
use App\Services\BookService;
use Throwable;

class BookController
{
    private BookRepository $bookRepo;
    private CategoryRepository $catRepo;
    private AuthorRepository $authorRepo;
    private BookService $bookService;
    private SiteSettingRepository $settingRepo;

    public function __construct()
    {
        $this->bookRepo = new BookRepository();
        $this->catRepo = new CategoryRepository();
        $this->authorRepo = new AuthorRepository();
        $this->bookService = new BookService();
        $this->settingRepo = new SiteSettingRepository();
    }

    public function index(): void
    {
        $status = $_GET['status'] ?? null;
        $search = $_GET['q'] ?? null;
        $categorySlug = $_GET['kategori'] ?? null;
        $page = max(1, (int)($_GET['page'] ?? 1));

        $paginated = $this->bookRepo->findPaginated(
            status: $status ?: null,
            categorySlug: $categorySlug ?: null,
            search: $search ?: null,
            page: $page,
            perPage: 15
        );

        $categories = $this->catRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/books/index', [
            'meta_title' => 'Kelola Katalog Buku | Panel Admin',
            'books' => $paginated['data'],
            'pagination' => $paginated,
            'categories' => $categories,
            'selectedCategory' => $categorySlug,
            'selectedStatus' => $status,
            'searchQuery' => $search,
            'settings' => $settings,
            'currentPage' => 'books'
        ], layout: 'layouts/admin');
    }

    public function create(): void
    {
        $categories = $this->catRepo->all();
        $authors = $this->authorRepo->all();
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/books/form', [
            'meta_title' => 'Tambah Buku Baru | Panel Admin',
            'categories' => $categories,
            'authors' => $authors,
            'book' => null,
            'selectedAuthorIds' => [],
            'settings' => $settings,
            'currentPage' => 'books'
        ], layout: 'layouts/admin');
    }

    public function store(): void
    {
        $authorIds = $_POST['author_ids'] ?? [];
        $coverFile = $_FILES['cover'] ?? null;
        $user = Session::get('auth_user');

        try {
            $bookId = $this->bookService->createBook($_POST, $authorIds, $coverFile, (int)($user['id'] ?? 0));
            Session::flash('success', 'Buku baru berhasil ditambahkan!');
            header('Location: /admin/buku');
            exit;
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
            Session::flash('old_input', $_POST);
            header('Location: /admin/buku/tambah');
            exit;
        }
    }

    public function edit(int $id): void
    {
        $book = $this->bookRepo->findById($id);
        if (!$book) {
            Session::flash('error', 'Buku tidak ditemukan.');
            header('Location: /admin/buku');
            exit;
        }

        $categories = $this->catRepo->all();
        $authors = $this->authorRepo->all();
        $selectedAuthorIds = array_column($book['authors'], 'id');
        $settings = $this->settingRepo->getAllAsMap();

        echo View::render('admin/books/form', [
            'meta_title' => 'Edit Buku: ' . $book['title'] . ' | Panel Admin',
            'categories' => $categories,
            'authors' => $authors,
            'book' => $book,
            'selectedAuthorIds' => $selectedAuthorIds,
            'settings' => $settings,
            'currentPage' => 'books'
        ], layout: 'layouts/admin');
    }

    public function update(int $id): void
    {
        $authorIds = $_POST['author_ids'] ?? [];
        $coverFile = $_FILES['cover'] ?? null;
        $user = Session::get('auth_user');

        try {
            $this->bookService->updateBook($id, $_POST, $authorIds, $coverFile, (int)($user['id'] ?? 0));
            Session::flash('success', 'Perubahan data buku berhasil disimpan!');
            header('Location: /admin/buku');
            exit;
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
            header('Location: /admin/buku/edit/' . $id);
            exit;
        }
    }

    public function delete(int $id): void
    {
        $user = Session::get('auth_user');
        try {
            $this->bookService->deleteBook($id, (int)($user['id'] ?? 0));
            Session::flash('success', 'Buku berhasil dihapus.');
        } catch (Throwable $e) {
            Session::flash('error', $e->getMessage());
        }

        header('Location: /admin/buku');
        exit;
    }
}
