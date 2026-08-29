<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;

/** @var array $book */
$authorName = $book['author_names'] ?? ($book['authors'][0]['name'] ?? 'Penulis Redaksi');
$coverPath = !empty($book['cover_path']) ? $book['cover_path'] : '/assets/img/default-book-cover.svg';
$coverAlt = $book['cover_alt'] ?: 'Sampul buku ' . $book['title'];
?>
<a href="/buku/<?= Security::e($book['slug']) ?>" class="book-card" aria-label="Lihat detail buku <?= Security::e($book['title']) ?>">
    <div class="book-cover-wrap">
        <img src="<?= Security::e($coverPath) ?>" alt="<?= Security::e($coverAlt) ?>" class="book-cover-img" loading="lazy" width="300" height="450">
        <?php if (!empty($book['is_featured'])): ?>
            <span class="book-badge-featured">Pilihan</span>
        <?php endif; ?>
    </div>
    <div class="book-info">
        <span class="book-category"><?= Security::e($book['category_name'] ?? 'Umum') ?></span>
        <h3 class="book-title"><?= Security::e($book['title']) ?></h3>
        <p class="book-author"><?= Security::e($authorName) ?></p>
        <div class="book-footer">
            <span class="book-price"><?= Format::rupiah($book['price']) ?></span>
            <span class="book-action-hint">Detail &rarr;</span>
        </div>
    </div>
</a>
