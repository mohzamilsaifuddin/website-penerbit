<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Mitra & Institusi</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Daftar logo institusi, asosiasi, atau perpustakaan mitra yang ditampilkan pada beranda.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Partners Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Mitra</th>
                    <th>Tautan Website</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($partners)): ?>
                    <?php foreach ($partners as $p): ?>
                        <tr>
                            <td><strong><?= Security::e($p['name']) ?></strong></td>
                            <td>
                                <?php if (!empty($p['website_url'])): ?>
                                    <a href="<?= Security::e($p['website_url']) ?>" target="_blank" style="color: var(--admin-primary); font-size: 0.8125rem;">
                                        <?= Security::e($p['website_url']) ?>
                                    </a>
                                <?php else: ?>
                                    <span style="color: var(--admin-muted); font-size: 0.8125rem;">(Tanpa tautan)</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/mitra/hapus/<?= $p['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus mitra <?= Security::e($p['name']) ?>?">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada data mitra.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah Mitra Baru</h3>
        <form action="/admin/mitra" method="POST" enctype="multipart/form-data">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="partnerName" class="form-label">Nama Lembaga / Mitra *</label>
                <input type="text" id="partnerName" name="name" class="form-control" required placeholder="Contoh: Perpustakaan Nasional RI">
            </div>

            <div class="form-group">
                <label for="partnerLogo" class="form-label">Logo Mitra (Maks 2 MB) *</label>
                <input type="file" id="partnerLogo" name="logo" class="form-control" required accept="image/*">
            </div>

            <div class="form-group">
                <label for="partnerUrl" class="form-label">Website Resmi (Opsional)</label>
                <input type="url" id="partnerUrl" name="website_url" class="form-control" placeholder="https://www.perpusnas.go.id">
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Mitra
            </button>
        </form>
    </div>
</div>
