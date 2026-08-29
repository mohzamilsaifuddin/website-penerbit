<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
use App\Helpers\View;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Katalog Buku</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Daftar seluruh buku yang terdaftar di penerbit (Draft, Published, Archived).
        </p>
    </div>
    <a href="/admin/buku/tambah" class="btn btn-primary btn-sm">
        + Tambah Buku Baru
    </a>
</div>

<div class="table-card">
    <!-- Filter bar -->
    <div class="table-toolbar">
        <form method="GET" action="/admin/buku" style="display: flex; gap: 12px; flex-wrap: wrap; align-items: center; width: 100%;">
            <input type="text" name="q" value="<?= Security::e($searchQuery ?? '') ?>" class="form-control" style="width: 260px; padding: 8px 12px;" placeholder="Cari judul atau penulis...">
            
            <select name="status" class="form-control" style="width: 160px; padding: 8px 12px;">
                <option value="">Semua Status</option>
                <option value="published" <?= ($selectedStatus === 'published') ? 'selected' : '' ?>>Published</option>
                <option value="draft" <?= ($selectedStatus === 'draft') ? 'selected' : '' ?>>Draft</option>
                <option value="archived" <?= ($selectedStatus === 'archived') ? 'selected' : '' ?>>Archived</option>
            </select>

            <select name="kategori" class="form-control" style="width: 180px; padding: 8px 12px;">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= Security::e($cat['slug']) ?>" <?= ($selectedCategory === $cat['slug']) ? 'selected' : '' ?>>
                        <?= Security::e($cat['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-sm btn-outline">Filter</button>
            <?php if (!empty($searchQuery) || !empty($selectedStatus) || !empty($selectedCategory)): ?>
                <a href="/admin/buku" class="btn btn-sm btn-outline" style="color: var(--admin-danger);">&times; Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Table -->
    <div style="overflow-x: auto;">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Sampul</th>
                    <th>Judul Buku & Penulis</th>
                    <th>Kategori</th>
                    <th>ISBN / Tahun</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($books)): ?>
                    <?php foreach ($books as $b): ?>
                        <tr>
                            <td>
                                <div style="width: 44px; height: 60px; border-radius: 4px; overflow: hidden; background: #eee;">
                                    <?php if (!empty($b['cover_path'])): ?>
                                        <img src="<?= Security::e($b['cover_path']) ?>" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <strong><?= Security::e($b['title']) ?></strong>
                                <?php if (!empty($b['is_featured'])): ?>
                                    <span style="font-size: 0.6875rem; background: var(--color-accent-light); color: var(--color-accent-hover); padding: 2px 6px; border-radius: 4px; font-weight: 700; margin-left: 6px;">Pilihan</span>
                                <?php endif; ?>
                                <br>
                                <span style="font-size: 0.8125rem; color: var(--admin-muted);"><?= Security::e($b['author_names'] ?? '-') ?></span>
                            </td>
                            <td><?= Security::e($b['category_name'] ?? 'Umum') ?></td>
                            <td>
                                <?= Security::e($b['isbn'] ?: '-') ?><br>
                                <span style="font-size: 0.75rem; color: var(--admin-muted);"><?= Security::e((string)($b['publication_year'] ?: '-')) ?></span>
                            </td>
                            <td><strong><?= Format::rupiah($b['price']) ?></strong></td>
                            <td>
                                <span class="badge badge-<?= $b['status'] ?>">
                                    <?= ucfirst($b['status']) ?>
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <?php if ($b['status'] === 'published'): ?>
                                    <a href="/buku/<?= Security::e($b['slug']) ?>" target="_blank" class="btn btn-sm btn-outline" style="padding: 4px 8px; font-size: 0.75rem;">Lihat</a>
                                <?php endif; ?>
                                <a href="/admin/buku/edit/<?= $b['id'] ?>" class="btn btn-sm btn-primary" style="padding: 4px 10px; font-size: 0.75rem;">Edit</a>
                                <form action="/admin/buku/hapus/<?= $b['id'] ?>" method="POST" style="display:inline;" data-confirm="Yakin ingin menghapus buku ini? Data akan dipindahkan ke arsip (soft delete).">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--admin-muted); padding: 40px;">
                            Tidak ada data buku yang sesuai.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php View::component('pagination', ['pagination' => $pagination]); ?>
</div>
