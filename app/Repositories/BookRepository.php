<?php

declare(strict_types=1);

namespace App\Repositories;

use PDO;

class BookRepository
{
    /**
     * Get paginated books with filters (for public catalog and admin table)
     */
    public function findPaginated(
        ?string $status = 'published',
        ?string $categorySlug = null,
        ?string $search = null,
        int $page = 1,
        int $perPage = 12,
        string $sortBy = 'newest'
    ): array {
        $offset = max(0, ($page - 1) * $perPage);
        $params = [];
        $where = ['b.deleted_at IS NULL'];

        if ($status !== null) {
            $where[] = 'b.status = :status';
            $params['status'] = $status;
        }

        if (!empty($categorySlug)) {
            $where[] = 'c.slug = :category_slug';
            $params['category_slug'] = $categorySlug;
        }

        if (!empty($search)) {
            $searchTerm = '%' . trim($search) . '%';
            $where[] = '(b.title LIKE :s1 OR b.synopsis LIKE :s2 OR b.isbn LIKE :s3 OR EXISTS (
                SELECT 1 FROM book_authors ba 
                JOIN authors a ON a.id = ba.author_id 
                WHERE ba.book_id = b.id AND a.name LIKE :s4
            ))';
            $params['s1'] = $searchTerm;
            $params['s2'] = $searchTerm;
            $params['s3'] = $searchTerm;
            $params['s4'] = $searchTerm;
        }

        $whereSql = implode(' AND ', $where);

        $orderSql = match ($sortBy) {
            'oldest' => 'b.created_at ASC',
            'title_asc' => 'b.title ASC',
            'title_desc' => 'b.title DESC',
            'price_low' => 'b.price ASC',
            'price_high' => 'b.price DESC',
            'featured' => 'b.is_featured DESC, b.sort_order ASC, b.created_at DESC',
            default => 'b.is_featured DESC, b.published_at DESC, b.created_at DESC',
        };

        // Total count
        $countSql = "SELECT COUNT(DISTINCT b.id) as total 
                     FROM books b 
                     LEFT JOIN categories c ON c.id = b.category_id 
                     WHERE {$whereSql}";
        $countRes = Database::queryOne($countSql, $params);
        $total = (int)($countRes['total'] ?? 0);

        $driver = Database::getConnection()->getAttribute(PDO::ATTR_DRIVER_NAME);
        $groupConcat = ($driver === 'sqlite') 
            ? "GROUP_CONCAT(a.name, ', ')" 
            : "GROUP_CONCAT(a.name ORDER BY ba.author_order SEPARATOR ', ')";

        // Fetch books
        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug,
                       {$groupConcat} as author_names
                FROM books b
                LEFT JOIN categories c ON c.id = b.category_id
                LEFT JOIN book_authors ba ON ba.book_id = b.id
                LEFT JOIN authors a ON a.id = ba.author_id
                WHERE {$whereSql}
                GROUP BY b.id
                ORDER BY {$orderSql}
                LIMIT {$perPage} OFFSET {$offset}";

        $books = Database::query($sql, $params);

        return [
            'data' => $books,
            'total' => $total,
            'per_page' => $perPage,
            'current_page' => $page,
            'last_page' => (int)ceil($total / $perPage),
        ];
    }

    /**
     * Get featured books for home page
     */
    public function findFeatured(int $limit = 6): array
    {
        $driver = Database::getConnection()->getAttribute(PDO::ATTR_DRIVER_NAME);
        $groupConcat = ($driver === 'sqlite') 
            ? "GROUP_CONCAT(a.name, ', ')" 
            : "GROUP_CONCAT(a.name ORDER BY ba.author_order SEPARATOR ', ')";

        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug,
                       {$groupConcat} as author_names
                FROM books b
                LEFT JOIN categories c ON c.id = b.category_id
                LEFT JOIN book_authors ba ON ba.book_id = b.id
                LEFT JOIN authors a ON a.id = ba.author_id
                WHERE b.status = 'published' AND b.deleted_at IS NULL
                GROUP BY b.id
                ORDER BY b.is_featured DESC, b.sort_order ASC, b.published_at DESC
                LIMIT {$limit}";
        return Database::query($sql);
    }

    /**
     * Find single published book by slug
     */
    public function findBySlug(string $slug, bool $publishedOnly = true): ?array
    {
        $where = ['b.slug = :slug', 'b.deleted_at IS NULL'];
        $params = ['slug' => $slug];

        if ($publishedOnly) {
            $where[] = "b.status = 'published'";
        }

        $whereSql = implode(' AND ', $where);

        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug
                FROM books b
                LEFT JOIN categories c ON c.id = b.category_id
                WHERE {$whereSql}
                LIMIT 1";
        $book = Database::queryOne($sql, $params);

        if (!$book) {
            return null;
        }

        $book['authors'] = $this->getAuthors((int)$book['id']);
        return $book;
    }

    /**
     * Find book by ID for admin
     */
    public function findById(int $id): ?array
    {
        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug
                FROM books b
                LEFT JOIN categories c ON c.id = b.category_id
                WHERE b.id = :id AND b.deleted_at IS NULL
                LIMIT 1";
        $book = Database::queryOne($sql, ['id' => $id]);

        if (!$book) {
            return null;
        }

        $book['authors'] = $this->getAuthors((int)$book['id']);
        return $book;
    }

    /**
     * Get authors for a specific book
     */
    public function getAuthors(int $bookId): array
    {
        $sql = "SELECT a.*, ba.author_order
                FROM authors a
                JOIN book_authors ba ON ba.author_id = a.id
                WHERE ba.book_id = :book_id
                ORDER BY ba.author_order ASC";
        return Database::query($sql, ['book_id' => $bookId]);
    }

    /**
     * Get related books in same category
     */
    public function findRelated(int $bookId, ?int $categoryId, int $limit = 4): array
    {
        if ($categoryId === null) {
            return [];
        }

        $driver = Database::getConnection()->getAttribute(PDO::ATTR_DRIVER_NAME);
        $groupConcat = ($driver === 'sqlite') 
            ? "GROUP_CONCAT(a.name, ', ')" 
            : "GROUP_CONCAT(a.name ORDER BY ba.author_order SEPARATOR ', ')";

        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug,
                       {$groupConcat} as author_names
                FROM books b
                LEFT JOIN categories c ON c.id = b.category_id
                LEFT JOIN book_authors ba ON ba.book_id = b.id
                LEFT JOIN authors a ON a.id = ba.author_id
                WHERE b.category_id = :category_id AND b.id != :book_id 
                  AND b.status = 'published' AND b.deleted_at IS NULL
                GROUP BY b.id
                ORDER BY b.published_at DESC
                LIMIT {$limit}";
        return Database::query($sql, ['category_id' => $categoryId, 'book_id' => $bookId]);
    }

    /**
     * Create new book and sync authors
     */
    public function create(array $data, array $authorIds = []): int
    {
        return (int)Database::transaction(function (PDO $pdo) use ($data, $authorIds) {
            $now = date('Y-m-d H:i:s');
            $publishedAt = ($data['status'] === 'published') ? ($data['published_at'] ?? $now) : null;

            $sql = 'INSERT INTO books (
                category_id, title, slug, isbn, publisher_name, synopsis, price,
                page_count, publication_year, cover_path, cover_alt, status,
                is_featured, sort_order, meta_title, meta_description, published_at,
                created_at, updated_at
            ) VALUES (
                :category_id, :title, :slug, :isbn, :publisher_name, :synopsis, :price,
                :page_count, :publication_year, :cover_path, :cover_alt, :status,
                :is_featured, :sort_order, :meta_title, :meta_description, :published_at,
                :created_at, :updated_at
            )';

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'category_id' => !empty($data['category_id']) ? (int)$data['category_id'] : null,
                'title' => $data['title'],
                'slug' => $data['slug'],
                'isbn' => !empty($data['isbn']) ? $data['isbn'] : null,
                'publisher_name' => !empty($data['publisher_name']) ? $data['publisher_name'] : 'Pustaka Cendekia Nusantara',
                'synopsis' => $data['synopsis'],
                'price' => (float)($data['price'] ?? 0),
                'page_count' => !empty($data['page_count']) ? (int)$data['page_count'] : null,
                'publication_year' => !empty($data['publication_year']) ? (int)$data['publication_year'] : null,
                'cover_path' => !empty($data['cover_path']) ? $data['cover_path'] : null,
                'cover_alt' => !empty($data['cover_alt']) ? $data['cover_alt'] : $data['title'],
                'status' => $data['status'] ?? 'draft',
                'is_featured' => (int)($data['is_featured'] ?? 0),
                'sort_order' => (int)($data['sort_order'] ?? 0),
                'meta_title' => !empty($data['meta_title']) ? $data['meta_title'] : null,
                'meta_description' => !empty($data['meta_description']) ? $data['meta_description'] : null,
                'published_at' => $publishedAt,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $bookId = (int)$pdo->lastInsertId();

            // Insert book authors
            $this->syncAuthorsInTransaction($pdo, $bookId, $authorIds);

            return $bookId;
        });
    }

    /**
     * Update existing book and sync authors
     */
    public function update(int $id, array $data, ?array $authorIds = null): void
    {
        Database::transaction(function (PDO $pdo) use ($id, $data, $authorIds) {
            $now = date('Y-m-d H:i:s');
            $existing = Database::queryOne('SELECT status, published_at FROM books WHERE id = :id', ['id' => $id]);
            
            $publishedAt = $existing['published_at'];
            if (($data['status'] ?? '') === 'published' && empty($publishedAt)) {
                $publishedAt = $now;
            } elseif (($data['status'] ?? '') !== 'published') {
                $publishedAt = null;
            }

            $sql = 'UPDATE books SET
                category_id = :category_id,
                title = :title,
                slug = :slug,
                isbn = :isbn,
                publisher_name = :publisher_name,
                synopsis = :synopsis,
                price = :price,
                page_count = :page_count,
                publication_year = :publication_year,
                cover_path = :cover_path,
                cover_alt = :cover_alt,
                status = :status,
                is_featured = :is_featured,
                sort_order = :sort_order,
                meta_title = :meta_title,
                meta_description = :meta_description,
                published_at = :published_at,
                updated_at = :updated_at
                WHERE id = :id';

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                'id' => $id,
                'category_id' => !empty($data['category_id']) ? (int)$data['category_id'] : null,
                'title' => $data['title'],
                'slug' => $data['slug'],
                'isbn' => !empty($data['isbn']) ? $data['isbn'] : null,
                'publisher_name' => !empty($data['publisher_name']) ? $data['publisher_name'] : 'Pustaka Cendekia Nusantara',
                'synopsis' => $data['synopsis'],
                'price' => (float)($data['price'] ?? 0),
                'page_count' => !empty($data['page_count']) ? (int)$data['page_count'] : null,
                'publication_year' => !empty($data['publication_year']) ? (int)$data['publication_year'] : null,
                'cover_path' => !empty($data['cover_path']) ? $data['cover_path'] : null,
                'cover_alt' => !empty($data['cover_alt']) ? $data['cover_alt'] : $data['title'],
                'status' => $data['status'] ?? 'draft',
                'is_featured' => (int)($data['is_featured'] ?? 0),
                'sort_order' => (int)($data['sort_order'] ?? 0),
                'meta_title' => !empty($data['meta_title']) ? $data['meta_title'] : null,
                'meta_description' => !empty($data['meta_description']) ? $data['meta_description'] : null,
                'published_at' => $publishedAt,
                'updated_at' => $now,
            ]);

            if ($authorIds !== null) {
                $this->syncAuthorsInTransaction($pdo, $id, $authorIds);
            }
        });
    }

    /**
     * Soft delete book
     */
    public function softDelete(int $id): void
    {
        $sql = 'UPDATE books SET deleted_at = :now WHERE id = :id';
        Database::execute($sql, ['now' => date('Y-m-d H:i:s'), 'id' => $id]);
    }

    /**
     * Sync authors inside transaction
     */
    private function syncAuthorsInTransaction(PDO $pdo, int $bookId, array $authorIds): void
    {
        $del = $pdo->prepare('DELETE FROM book_authors WHERE book_id = :book_id');
        $del->execute(['book_id' => $bookId]);

        if (!empty($authorIds)) {
            $ins = $pdo->prepare('INSERT INTO book_authors (book_id, author_id, author_order) VALUES (:book_id, :author_id, :order)');
            $order = 1;
            foreach ($authorIds as $authorId) {
                if (!empty($authorId)) {
                    $ins->execute([
                        'book_id' => $bookId,
                        'author_id' => (int)$authorId,
                        'order' => $order++
                    ]);
                }
            }
        }
    }
}
