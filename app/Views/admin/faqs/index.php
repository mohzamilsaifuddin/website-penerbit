<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Tanya Jawab (FAQ)</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Daftar pertanyaan dan jawaban yang membantu penulis dan pembaca memahami layanan.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- FAQ Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Pertanyaan</th>
                    <th>Jawaban</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($faqs)): ?>
                    <?php foreach ($faqs as $f): ?>
                        <tr>
                            <td>
                                <strong><?= Security::e($f['question']) ?></strong>
                            </td>
                            <td>
                                <span style="font-size: 0.8125rem; color: var(--admin-muted);">
                                    <?= Security::e(\App\Helpers\Format::truncate($f['answer'], 80)) ?>
                                </span>
                            </td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/faq/hapus/<?= $f['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus FAQ ini?">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada FAQ.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah FAQ Baru</h3>
        <form action="/admin/faq" method="POST">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="faqQ" class="form-label">Pertanyaan *</label>
                <input type="text" id="faqQ" name="question" class="form-control" required placeholder="Contoh: Berapa lama proses pendaftaran ISBN?">
            </div>

            <div class="form-group">
                <label for="faqA" class="form-label">Jawaban Lengkap *</label>
                <textarea id="faqA" name="answer" class="form-control" rows="5" required placeholder="Tuliskan jawaban yang ramah dan informatif..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Tanya Jawab
            </button>
        </form>
    </div>
</div>
