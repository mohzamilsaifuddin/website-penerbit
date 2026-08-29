<?php

declare(strict_types=1);

namespace App\Services;

use App\Helpers\Format;
use App\Repositories\AuditLogRepository;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use RuntimeException;

class BookService
{
    private BookRepository $bookRepo;
    private CategoryRepository $catRepo;
    private UploadService $uploadService;
    private AuditLogRepository $auditRepo;

    public function __construct()
    {
        $this->bookRepo = new BookRepository();
        $this->catRepo = new CategoryRepository();
        $this->uploadService = new UploadService();
        $this->auditRepo = new AuditLogRepository();
    }

    /**
     * Create a new book
     */
    public function createBook(array $data, array $authorIds, ?array $coverFile = null, ?int $userId = null): int
    {
        $this->validateBookData($data);

        // Generate and ensure unique slug
        $baseSlug = !empty($data['slug']) ? Format::slugify($data['slug']) : Format::slugify($data['title']);
        $slug = $this->ensureUniqueSlug($baseSlug);
        $data['slug'] = $slug;

        // Handle cover upload
        if ($coverFile && !empty($coverFile['tmp_name'])) {
            $data['cover_path'] = $this->uploadService->uploadImage($coverFile, 'books');
        }

        $bookId = $this->bookRepo->create($data, $authorIds);
        $this->auditRepo->log($userId, 'create_book', 'books', $bookId, ['title' => $data['title']]);

        return $bookId;
    }

    /**
     * Update an existing book
     */
    public function updateBook(int $id, array $data, array $authorIds, ?array $coverFile = null, ?int $userId = null): void
    {
        $existing = $this->bookRepo->findById($id);
        if (!$existing) {
            throw new RuntimeException('Buku tidak ditemukan.');
        }

        $this->validateBookData($data);

        // Slug handling
        $baseSlug = !empty($data['slug']) ? Format::slugify($data['slug']) : Format::slugify($data['title']);
        $slug = $this->ensureUniqueSlug($baseSlug, $id);
        $data['slug'] = $slug;

        // Handle cover replacement
        if ($coverFile && !empty($coverFile['tmp_name'])) {
            $newCoverPath = $this->uploadService->uploadImage($coverFile, 'books');
            // Delete previous cover if exists
            if (!empty($existing['cover_path'])) {
                $this->uploadService->deleteFile($existing['cover_path']);
            }
            $data['cover_path'] = $newCoverPath;
        } else {
            $data['cover_path'] = $existing['cover_path'];
        }

        $this->bookRepo->update($id, $data, $authorIds);
        $this->auditRepo->log($userId, 'update_book', 'books', $id, ['title' => $data['title']]);
    }

    /**
     * Soft delete a book
     */
    public function deleteBook(int $id, ?int $userId = null): void
    {
        $existing = $this->bookRepo->findById($id);
        if (!$existing) {
            throw new RuntimeException('Buku tidak ditemukan.');
        }

        $this->bookRepo->softDelete($id);
        $this->auditRepo->log($userId, 'delete_book', 'books', $id, ['title' => $existing['title']]);
    }

    /**
     * Validate common book input fields
     */
    private function validateBookData(array $data): void
    {
        if (empty(trim($data['title'] ?? ''))) {
            throw new RuntimeException('Judul buku wajib diisi.');
        }

        if (empty(trim($data['synopsis'] ?? ''))) {
            throw new RuntimeException('Sinopsis buku wajib diisi.');
        }

        if (!empty($data['category_id']) && !$this->catRepo->findById((int)$data['category_id'])) {
            throw new RuntimeException('Kategori yang dipilih tidak valid.');
        }

        if (!in_array($data['status'] ?? '', ['draft', 'published', 'archived'], true)) {
            throw new RuntimeException('Status publikasi tidak valid.');
        }
    }

    /**
     * Ensure slug uniqueness
     */
    private function ensureUniqueSlug(string $slug, ?int $excludeId = null): string
    {
        $original = $slug;
        $counter = 1;

        while (true) {
            $existing = $this->bookRepo->findBySlug($slug, false);
            if (!$existing || ($excludeId && (int)$existing['id'] === $excludeId)) {
                return $slug;
            }
            $slug = $original . '-' . $counter;
            $counter++;
        }
    }
}
