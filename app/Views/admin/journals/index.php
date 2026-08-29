<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kelola Jurnal Ilmiah</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Daftar jurnal peer-reviewed terbitan berkala yang terafiliasi dengan penerbit.
        </p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.4fr 1fr; gap: 24px;">
    <!-- Journals Table -->
    <div class="table-card">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama Jurnal</th>
                    <th>ISSN</th>
                    <th>Periode</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($journals)): ?>
                    <?php foreach ($journals as $j): ?>
                        <tr>
                            <td>
                                <strong><?= Security::e($j['name']) ?></strong>
                            </td>
                            <td><?= Security::e($j['e_issn'] ?: '-') ?></td>
                            <td><?= Security::e($j['publication_period'] ?: '-') ?></td>
                            <td style="text-align: right; white-space: nowrap;">
                                <form action="/admin/jurnal/hapus/<?= $j['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus jurnal <?= Security::e($j['name']) ?>?">
                                    <?= Security::csrfField() ?>
                                    <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada jurnal.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Create Form -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">+ Tambah Jurnal Baru</h3>
        <form action="/admin/jurnal" method="POST">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="jName" class="form-label">Nama Jurnal Ilmiah *</label>
                <input type="text" id="jName" name="name" class="form-control" required data-slug-source placeholder="Contoh: Jurnal Riset Sains Terapan">
            </div>

            <div class="form-group">
                <label for="jSlug" class="form-label">Slug URL</label>
                <input type="text" id="jSlug" name="slug" class="form-control" data-slug-target placeholder="jurnal-riset-sains-terapan">
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jEissn" class="form-label">E-ISSN</label>
                    <input type="text" id="jEissn" name="e_issn" class="form-control" placeholder="2987-1234">
                </div>
                <div class="form-group">
                    <label for="jPissn" class="form-label">P-ISSN</label>
                    <input type="text" id="jPissn" name="p_issn" class="form-control" placeholder="2987-5678">
                </div>
            </div>

            <div class="form-group">
                <label for="jPeriod" class="form-label">Periode Terbit</label>
                <input type="text" id="jPeriod" name="publication_period" class="form-control" placeholder="Contoh: 3 Kali Setahun (April, Agustus, Desember)">
            </div>

            <div class="form-group">
                <label for="jUrl" class="form-label">Tautan Eksternal Portal OJS</label>
                <input type="url" id="jUrl" name="external_url" class="form-control" placeholder="https://ejournal.institusi.ac.id">
            </div>

            <div class="form-group">
                <label for="jDesc" class="form-label">Deskripsi Jurnal *</label>
                <textarea id="jDesc" name="description" class="form-control" rows="3" required placeholder="Fokus kajian dan profil jurnal..."></textarea>
            </div>

            <div class="form-group">
                <label for="jScope" class="form-label">Scope / Cakupan Topik</label>
                <textarea id="jScope" name="scope_text" class="form-control" rows="2" placeholder="Daftar topik keilmuan yang diterima..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                Simpan Jurnal
            </button>
        </form>
    </div>
</div>
