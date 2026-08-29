<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Alur Prosedur Penerbitan</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Tahapan dan alur kerja penerbitan naskah yang ditampilkan kepada calon penulis.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Steps Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Urutan</th>
                    <th>Judul Langkah</th>
                    <th>Deskripsi</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($steps)): ?>
                    <?php foreach ($steps as $idx => $s): ?>
                        <tr>
                            <td><strong><?= $idx + 1 ?></strong></td>
                            <td><strong><?= Security::e($s['title']) ?></strong></td>
                            <td>
                                <span style="font-size: 0.8125rem; color: var(--admin-muted);">
                                    <?= Security::e(\App\Helpers\Format::truncate($s['description'], 70)) ?>
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/prosedur/hapus/<?= $s['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus langkah <?= Security::e($s['title']) ?>?">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada langkah prosedur.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah Langkah Baru</h3>
        <form action="/admin/prosedur" method="POST">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="stepTitle" class="form-label">Judul Langkah *</label>
                <input type="text" id="stepTitle" name="title" class="form-control" required placeholder="Contoh: Pengiriman & Review Naskah">
            </div>

            <div class="form-group">
                <label for="stepOrder" class="form-label">Urutan Tampil (Angka)</label>
                <input type="number" id="stepOrder" name="sort_order" class="form-control" value="<?= count($steps) + 1 ?>">
            </div>

            <div class="form-group">
                <label for="stepDesc" class="form-label">Deskripsi Lengkap *</label>
                <textarea id="stepDesc" name="description" class="form-control" rows="4" required placeholder="Penjelasan detail mengenai langkah ini..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Langkah Prosedur
            </button>
        </form>
    </div>
</div>
