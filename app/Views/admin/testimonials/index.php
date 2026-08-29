<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Testimoni Penulis</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Testimoni pengalaman nyata penulis untuk membangun kredibilitas publikasi.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Testimonials Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Penulis</th>
                    <th>Kutipan</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($testimonials)): ?>
                    <?php foreach ($testimonials as $t): ?>
                        <tr>
                            <td>
                                <strong><?= Security::e($t['person_name']) ?></strong><br>
                                <span style="font-size: 0.75rem; color: var(--admin-muted);"><?= Security::e($t['person_role'] ?? 'Penulis') ?></span>
                            </td>
                            <td>
                                <span style="font-size: 0.8125rem;">
                                    “<?= Security::e(\App\Helpers\Format::truncate($t['quote_text'], 70)) ?>”
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/testimoni/hapus/<?= $t['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus testimoni dari <?= Security::e($t['person_name']) ?>?">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada testimoni.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah Testimoni Baru</h3>
        <form action="/admin/testimoni" method="POST">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="tName" class="form-label">Nama Penulis / Akademisi *</label>
                <input type="text" id="tName" name="person_name" class="form-control" required placeholder="Contoh: Dr. Hendra, M.T.">
            </div>

            <div class="form-group">
                <label for="tRole" class="form-label">Jabatan / Institusi</label>
                <input type="text" id="tRole" name="person_role" class="form-control" placeholder="Contoh: Dosen Universitas Airlangga">
            </div>

            <div class="form-group">
                <label for="tQuote" class="form-label">Isi Kutipan Testimoni *</label>
                <textarea id="tQuote" name="quote_text" class="form-control" rows="4" required placeholder="Pengalaman mengenai proses cetak, pengurusan ISBN, atau layout..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Testimoni
            </button>
        </form>
    </div>
</div>
