<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
use App\Helpers\Seo;
use App\Helpers\View;

$appUrl = rtrim($settings['app_url'] ?? 'http://localhost:8000', '/');
$authorNames = !empty($book['authors']) ? implode(', ', array_column($book['authors'], 'name')) : 'Tim Redaksi';
$coverPath = !empty($book['cover_path']) ? $book['cover_path'] : '/assets/img/default-book-cover.svg';
$coverAlt = $book['cover_alt'] ?: 'Sampul buku ' . $book['title'];

// Structured Data
View::startSection('head');
echo Seo::bookSchema($book, $appUrl);
echo Seo::breadcrumbSchema([
    'Beranda' => '/',
    'Katalog' => '/katalog',
    ($book['category_name'] ?? 'Buku') => '/katalog?kategori=' . ($book['category_slug'] ?? ''),
    $book['title'] => '/buku/' . $book['slug']
], $appUrl);
View::endSection();
?>

<div class="container" style="padding-top: 32px;">
    <!-- Breadcrumb Nav -->
    <nav class="breadcrumb-nav" aria-label="Breadcrumb">
        <a href="/">Beranda</a>
        <span>/</span>
        <a href="/katalog">Katalog</a>
        <span>/</span>
        <?php if (!empty($book['category_name'])): ?>
            <a href="/katalog?kategori=<?= Security::e($book['category_slug']) ?>">
                <?= Security::e($book['category_name']) ?>
            </a>
            <span>/</span>
        <?php endif; ?>
        <span style="color: var(--color-primary); font-weight: 500;"><?= Security::e(Format::truncate($book['title'], 45)) ?></span>
    </nav>

    <div class="book-detail-grid">
        <!-- Col 1: Sampul & Tombol Pesan -->
        <div>
            <div class="book-detail-cover-box">
                <div style="aspect-ratio: 2/3; overflow: hidden; border-radius: var(--radius-sm); margin-bottom: 20px; background-color: var(--color-soft);">
                    <img src="<?= Security::e($coverPath) ?>" alt="<?= Security::e($coverAlt) ?>" style="width: 100%; height: 100%; object-fit: cover;" width="380" height="570">
                </div>

                <div style="margin-bottom: 20px; text-align: center;">
                    <span style="font-size: 0.8125rem; color: var(--color-muted); text-transform: uppercase;">Harga Buku</span>
                    <div style="font-family: var(--font-serif); font-size: 2rem; font-weight: 700; color: var(--color-primary);">
                        <?= Format::rupiah($book['price']) ?>
                    </div>
                </div>

                <!-- Primary CTA: WhatsApp -->
                <a href="<?= Security::e($whatsappUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-full btn-lg" style="margin-bottom: 12px;">
                    Pesan via WhatsApp
                </a>

                <!-- Secondary CTA -->
                <a href="/layanan" class="btn btn-outline btn-full btn-sm">
                    Tertarik Menerbitkan Naskah Serupa?
                </a>
            </div>
        </div>

        <!-- Col 2: Metadata, Sinopsis & Detail -->
        <div>
            <?php if (!empty($book['category_name'])): ?>
                <span class="section-badge"><?= Security::e($book['category_name']) ?></span>
            <?php endif; ?>

            <h1 style="font-size: 2.25rem; margin-bottom: 12px; line-height: 1.25;">
                <?= Security::e($book['title']) ?>
            </h1>

            <p style="font-size: 1.125rem; color: var(--color-muted); margin-bottom: 24px;">
                Penulis: <strong style="color: var(--color-primary);"><?= Security::e($authorNames) ?></strong>
            </p>

            <!-- Metadata Table -->
            <table class="book-detail-meta-table">
                <tbody>
                    <tr>
                        <td>Penerbit</td>
                        <td><strong><?= Security::e($book['publisher_name'] ?: 'Pustaka Cendekia Nusantara') ?></strong></td>
                    </tr>
                    <tr>
                        <td>ISBN</td>
                        <td><?= Security::e($book['isbn'] ?: 'Dalam Proses / QRCBN') ?></td>
                    </tr>
                    <tr>
                        <td>Tahun Terbit</td>
                        <td><?= Security::e((string)($book['publication_year'] ?: '-')) ?></td>
                    </tr>
                    <tr>
                        <td>Jumlah Halaman</td>
                        <td><?= !empty($book['page_count']) ? Security::e((string)$book['page_count']) . ' Halaman' : '-' ?></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td><span class="badge badge-published">Tersedia untuk Dipesan</span></td>
                    </tr>
                </tbody>
            </table>

            <!-- Sinopsis -->
            <div>
                <h3 style="font-size: 1.35rem; margin-bottom: 12px;">Sinopsis Buku</h3>
                <div class="book-synopsis-box">
                    <?= nl2br(Security::e($book['synopsis'])) ?>
                </div>
            </div>

            <!-- Author Bios if available -->
            <?php if (!empty($book['authors'])): ?>
                <div style="margin-top: 36px;">
                    <h3 style="font-size: 1.35rem; margin-bottom: 16px;">Tentang Penulis</h3>
                    <?php foreach ($book['authors'] as $author): ?>
                        <div style="background-color: var(--color-soft); border-radius: var(--radius-sm); padding: 20px; margin-bottom: 14px;">
                            <h4 style="font-size: 1.125rem; margin-bottom: 6px;"><?= Security::e($author['name']) ?></h4>
                            <?php if (!empty($author['bio'])): ?>
                                <p style="font-size: 0.875rem; color: var(--color-muted); line-height: 1.6;">
                                    <?= Security::e($author['bio']) ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Related Books -->
    <?php if (!empty($relatedBooks)): ?>
        <div style="margin-top: 60px; padding-top: 40px; border-top: 1px solid var(--color-border); margin-bottom: 60px;">
            <div style="margin-bottom: 28px;">
                <span class="section-badge">Rekomendasi</span>
                <h2 class="section-title" style="font-size: 1.75rem;">Buku Terkait dalam Kategori Ini</h2>
            </div>

            <div class="books-grid">
                <?php foreach ($relatedBooks as $related): ?>
                    <?php View::component('book_card', ['book' => $related]); ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
