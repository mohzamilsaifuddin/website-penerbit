<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Penulis & Kontributor</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Daftar penulis buku, dosen, dan peneliti yang terafiliasi dengan karya terbitan.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Author List Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Penulis</th>
                    <th>Bio Singkat</th>
                    <th>Buku</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($authors)): ?>
                    <?php foreach ($authors as $a): ?>
                        <tr>
                            <td>
                                <strong><?= Security::e($a['name']) ?></strong>
                            </td>
                            <td>
                                <span style="font-size: 0.8125rem; color: var(--admin-muted);">
                                    <?= Security::e(\App\Helpers\Format::truncate($a['bio'] ?? '-', 60)) ?>
                                </span>
                            </td>
                            <td><?= $a['books_count'] ?? 0 ?> Buku</td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/penulis/hapus/<?= $a['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus penulis <?= Security::e($a['name']) ?>? Penulis yang terhubung dengan buku tidak dapat dihapus.">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada data penulis.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah Penulis Baru</h3>
        <form action="/admin/penulis" method="POST" enctype="multipart/form-data">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="authorName" class="form-label">Nama Lengkap & Gelar *</label>
                <input type="text" id="authorName" name="name" class="form-control" required data-slug-source placeholder="Contoh: Prof. Dr. Ahmad, M.Pd.">
            </div>

            <div class="form-group">
                <label for="authorSlug" class="form-label">Slug URL</label>
                <input type="text" id="authorSlug" name="slug" class="form-control" data-slug-target placeholder="prof-dr-ahmad-mpd">
            </div>

            <div class="form-group">
                <label for="authorBio" class="form-label">Biografi Singkat</label>
                <textarea id="authorBio" name="bio" class="form-control" rows="4" placeholder="Riwayat akademis, institusi, atau kepakaran penulis..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Penulis
            </button>
        </form>
    </div>
</div>
