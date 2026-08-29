<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Kategori Buku</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Kategori buku mempermudah pengunjung dalam menelusuri katalog terbitan.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Categories List Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Kategori</th>
                    <th>Slug</th>
                    <th>Jumlah Buku</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                        <tr>
                            <td>
                                <strong><?= Security::e($cat['name']) ?></strong>
                                <?php if (!empty($cat['description'])): ?>
                                    <br><span style="font-size: 0.75rem; color: var(--admin-muted);"><?= Security::e($cat['description']) ?></span>
                                <?php endif; ?>
                            </td>
                            <td><code><?= Security::e($cat['slug']) ?></code></td>
                            <td><?= $cat['books_count'] ?? 0 ?> Buku</td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/kategori/hapus/<?= $cat['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus kategori <?= Security::e($cat['name']) ?>? Kategori yang memiliki buku tidak dapat dihapus.">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada kategori.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah Kategori Baru</h3>
        <form action="/admin/kategori" method="POST">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="catName" class="form-label">Nama Kategori *</label>
                <input type="text" id="catName" name="name" class="form-control" required data-slug-source placeholder="Contoh: Sosiologi & Budaya">
            </div>

            <div class="form-group">
                <label for="catSlug" class="form-label">Slug URL</label>
                <input type="text" id="catSlug" name="slug" class="form-control" data-slug-target placeholder="sosiologi-dan-budaya">
            </div>

            <div class="form-group">
                <label for="catDesc" class="form-label">Deskripsi Singkat</label>
                <textarea id="catDesc" name="description" class="form-control" rows="3" placeholder="Penjelasan singkat mengenai cakupan kategori..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Kategori
            </button>
        </form>
    </div>
</div>
