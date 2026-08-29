<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
use App\Helpers\View;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Kotak Masuk Pesan & Pertanyaan</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Pesan yang dikirimkan oleh pengunjung melalui formulir kontak website.
        </p>
    </div>
</div>

<div class="table-card">
    <div class="table-toolbar">
        <form method="GET" action="/admin/pesan" style="display: flex; gap: 12px; align-items: center;">
            <select name="status" class="form-control" style="width: 180px; padding: 8px 12px;">
                <option value="">Semua Status</option>
                <option value="new" <?= ($selectedStatus === 'new') ? 'selected' : '' ?>>Pesan Baru (Unread)</option>
                <option value="read" <?= ($selectedStatus === 'read') ? 'selected' : '' ?>>Sudah Dibaca</option>
                <option value="archived" <?= ($selectedStatus === 'archived') ? 'selected' : '' ?>>Diarsipkan</option>
            </select>
            <button type="submit" class="btn btn-sm btn-outline">Filter</button>
            <?php if (!empty($selectedStatus)): ?>
                <a href="/admin/pesan" class="btn btn-sm btn-outline" style="color: var(--admin-danger);">&times; Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <table class="admin-table">
        <thead>
            <tr>
                <th style="width: 40px;"></th>
                <th>Nama Pengirim</th>
                <th>Kontak (Email / Telp)</th>
                <th>Subjek Pesan</th>
                <th>Tanggal Masuk</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($messages)): ?>
                <?php foreach ($messages as $m): ?>
                    <tr style="<?= $m['status'] === 'new' ? 'background-color: #fefcf6; font-weight: 600;' : '' ?>">
                        <td>
                            <?php if ($m['status'] === 'new'): ?>
                                <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background-color: var(--admin-danger);" title="Pesan Baru"></span>
                            <?php endif; ?>
                        </td>
                        <td><?= Security::e($m['name']) ?></td>
                        <td>
                            <?= Security::e($m['email'] ?: '-') ?><br>
                            <span style="font-size: 0.75rem; color: var(--admin-muted);"><?= Security::e($m['phone'] ?: '') ?></span>
                        </td>
                        <td>
                            <a href="/admin/pesan/<?= $m['id'] ?>" style="color: var(--admin-primary); text-decoration: underline;">
                                <?= Security::e(Format::truncate($m['subject'], 45)) ?>
                            </a>
                        </td>
                        <td>
                            <span style="font-size: 0.8125rem; color: var(--admin-muted);">
                                <?= Format::indonesianDate($m['created_at'], true) ?>
                            </span>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <a href="/admin/pesan/<?= $m['id'] ?>" class="btn btn-sm btn-outline" style="padding: 4px 10px; font-size: 0.75rem;">Buka</a>
                            <form action="/admin/pesan/hapus/<?= $m['id'] ?>" method="POST" style="display:inline;" data-confirm="Hapus pesan ini dari database?">
                                <?= Security::csrfField() ?>
                                <button type="submit" class="btn btn-sm btn-outline" style="color: var(--admin-danger); padding: 4px 8px; font-size: 0.75rem;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--admin-muted); padding: 40px;">
                        Tidak ada pesan masuk.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <?php View::component('pagination', ['pagination' => $pagination]); ?>
</div>
