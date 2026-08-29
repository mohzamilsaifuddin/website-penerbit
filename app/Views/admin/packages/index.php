<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Paket Penerbitan</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Daftar paket biaya dan fasilitas penerbitan yang ditampilkan pada halaman Layanan.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Packages Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Paket</th>
                    <th>Harga</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($packages)): ?>
                    <?php foreach ($packages as $pkg): ?>
                        <?php 
                            $feats = is_string($pkg['features_json']) ? json_decode($pkg['features_json'], true) : ($pkg['features_json'] ?? []);
                        ?>
                        <tr>
                            <td>
                                <strong><?= Security::e($pkg['name']) ?></strong>
                                <?php if (!empty($pkg['badge_text'])): ?>
                                    <span style="font-size: 0.6875rem; background: var(--color-accent-light); color: var(--color-accent-hover); padding: 2px 6px; border-radius: 4px; font-weight: 700; margin-left: 4px;">
                                        <?= Security::e($pkg['badge_text']) ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?= Format::rupiah($pkg['price']) ?></strong></td>
                            <td><?= is_array($feats) ? count($feats) : 0 ?> item</td>
                            <td>
                                <span class="badge badge-<?= $pkg['is_active'] ? 'active' : 'muted' ?>">
                                    <?= $pkg['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/paket/hapus/<?= $pkg['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus paket <?= Security::e($pkg['name']) ?>?">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada paket.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah Paket Baru</h3>
        <form action="/admin/paket" method="POST">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="pkgName" class="form-label">Nama Paket *</label>
                <input type="text" id="pkgName" name="name" class="form-control" required data-slug-source placeholder="Contoh: Paket Monograf Riset">
            </div>

            <div class="form-group">
                <label for="pkgSlug" class="form-label">Slug URL</label>
                <input type="text" id="pkgSlug" name="slug" class="form-control" data-slug-target placeholder="paket-monograf-riset">
            </div>

            <div class="form-group">
                <label for="pkgPrice" class="form-label">Biaya Paket (Rp) *</label>
                <input type="number" step="1000" id="pkgPrice" name="price" class="form-control" required placeholder="2500000">
            </div>

            <div class="form-group">
                <label for="pkgBadge" class="form-label">Label Badge (Opsional)</label>
                <input type="text" id="pkgBadge" name="badge_text" class="form-control" placeholder="Misal: Terpopuler, Rekomendasi">
            </div>

            <div class="form-group">
                <label for="pkgShortDesc" class="form-label">Deskripsi Ringkas</label>
                <input type="text" id="pkgShortDesc" name="short_description" class="form-control" placeholder="Target peruntukan paket ini...">
            </div>

            <div class="form-group">
                <label for="pkgFeatures" class="form-label">Daftar Fasilitas (1 baris per item fasilitas) *</label>
                <textarea id="pkgFeatures" name="features_raw" class="form-control" rows="5" required placeholder="ISBN Resmi Perpusnas RI&#10;Tata Letak Standar UNESCO&#10;Desain Cover Custom&#10;10 Eksemplar Buku Cetak&#10;Sertifikat Penulis"></textarea>
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 8px; font-weight: 600; cursor: pointer;">
                    <input type="checkbox" name="is_featured" value="1">
                    <span>Tandai Sebagai Paket Unggulan (Border Emas)</span>
                </label>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Paket Penerbitan
            </button>
        </form>
    </div>
</div>
