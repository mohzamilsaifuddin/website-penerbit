<?php

declare(strict_types=1);

use App\Helpers\Security;
use App\Helpers\View;

$totalBooks = (int)($pagination['total'] ?? count($books));
?>

<!-- Header -->
<div class="catalog-header">
    <div class="container" style="text-align: center;">
        <span class="section-badge">Katalog Resmi</span>
        <h1 class="section-title">Koleksi Terbitan Buku</h1>
        <p class="section-subtitle">Temukan buku referensi akademik, monograf penelitian, buku ajar, dan karya sastra berkualitas.</p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <!-- Filter & Search Bar -->
        <div class="catalog-filter-card">
            <form method="GET" action="/katalog" class="filter-form-grid">
                <!-- Search Query -->
                <div>
                    <label for="searchQuery" class="form-label" style="margin-bottom: 4px;">Pencarian</label>
                    <input type="text" id="searchQuery" name="q" value="<?= Security::e($searchQuery ?? '') ?>" class="input-search" placeholder="Cari judul, ISBN, atau nama penulis...">
                </div>

                <!-- Category Filter -->
                <div>
                    <label for="categoryFilter" class="form-label" style="margin-bottom: 4px;">Kategori</label>
                    <select id="categoryFilter" name="kategori" class="select-input">
                        <option value="">Semua Kategori</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= Security::e($cat['slug']) ?>" <?= ($selectedCategory === $cat['slug']) ? 'selected' : '' ?>>
                                <?= Security::e($cat['name']) ?> (<?= $cat['books_count'] ?? 0 ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Sorting -->
                <div>
                    <label for="sortFilter" class="form-label" style="margin-bottom: 4px;">Urutan</label>
                    <select id="sortFilter" name="urutan" class="select-input">
                        <option value="newest" <?= ($sortBy === 'newest') ? 'selected' : '' ?>>Terbaru</option>
                        <option value="featured" <?= ($sortBy === 'featured') ? 'selected' : '' ?>>Buku Pilihan</option>
                        <option value="title_asc" <?= ($sortBy === 'title_asc') ? 'selected' : '' ?>>Judul A-Z</option>
                        <option value="title_desc" <?= ($sortBy === 'title_desc') ? 'selected' : '' ?>>Judul Z-A</option>
                        <option value="price_low" <?= ($sortBy === 'price_low') ? 'selected' : '' ?>>Harga Terendah</option>
                        <option value="price_high" <?= ($sortBy === 'price_high') ? 'selected' : '' ?>>Harga Tertinggi</option>
                    </select>
                </div>

                <!-- Submit Button -->
                <div style="align-self: flex-end;">
                    <button type="submit" class="btn btn-primary btn-full" style="padding: 12px 20px;">
                        Terapkan
                    </button>
                </div>
            </form>
        </div>

        <!-- Result Info & Active Filters -->
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
            <p style="color: var(--color-muted); font-size: 0.9375rem;">
                Menampilkan <strong><?= count($books) ?></strong> dari total <strong><?= $totalBooks ?></strong> judul buku terbitan.
            </p>

            <?php if (!empty($searchQuery) || !empty($selectedCategory) || $sortBy !== 'newest'): ?>
                <a href="/katalog" class="btn btn-sm btn-outline" style="font-size: 0.8125rem;">
                    &times; Reset Filter
                </a>
            <?php endif; ?>
        </div>

        <!-- Books Grid -->
        <?php if (!empty($books)): ?>
            <div class="books-grid">
                <?php foreach ($books as $book): ?>
                    <?php View::component('book_card', ['book' => $book]); ?>
                <?php endforeach; ?>
            </div>

            <!-- Pagination Component -->
            <?php View::component('pagination', ['pagination' => $pagination]); ?>
        <?php else: ?>
            <!-- Empty State -->
            <div style="background-color: var(--color-surface); border: 1px dashed var(--color-border); border-radius: var(--radius-md); padding: 60px 20px; text-align: center; margin-block: 20px;">
                <div style="margin-bottom: 16px; color: var(--color-muted);">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin: 0 auto;"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"></path><path d="M6 6h10"></path><path d="M6 10h10"></path></svg>
                </div>
                <h3 style="font-size: 1.35rem; margin-bottom: 8px;">Tidak Ada Buku yang Ditemukan</h3>
                <p style="color: var(--color-muted); max-width: 480px; margin-inline: auto; margin-bottom: 24px;">
                    Maaf, tidak ada buku yang sesuai dengan kata kunci atau filter yang Anda pilih. Silakan coba kata kunci lain atau reset filter.
                </p>
                <a href="/katalog" class="btn btn-primary">Tampilkan Semua Buku</a>
            </div>
        <?php endif; ?>
    </div>
</section>
