<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Ringkasan Dashboard</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Selamat datang, <strong><?= Security::e($user['name'] ?? 'Admin') ?></strong>! Berikut adalah ringkasan data penerbitan buku saat ini.
        </p>
    </div>
    <a href="/admin/buku/tambah" class="btn btn-primary btn-sm">
        + Tambah Buku Baru
    </a>
</div>

<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Buku Terdaftar</div>
        <div class="stat-value"><?= $stats['total_books'] ?></div>
        <span style="font-size: 0.75rem; color: var(--admin-success);">
            <?= $stats['published_books'] ?> berstatus terbit (published)
        </span>
    </div>

    <div class="stat-card">
        <div class="stat-label">Kategori Buku</div>
        <div class="stat-value"><?= $stats['total_categories'] ?></div>
        <span style="font-size: 0.75rem; color: var(--admin-muted);">Kategori aktif</span>
    </div>

    <div class="stat-card">
        <div class="stat-label">Pesan Masuk Baru</div>
        <div class="stat-value" style="color: <?= $stats['unread_messages'] > 0 ? 'var(--admin-danger)' : 'var(--admin-primary)' ?>;">
            <?= $stats['unread_messages'] ?>
        </div>
        <a href="/admin/pesan" style="font-size: 0.75rem; color: var(--admin-primary); font-weight: 600;">Lihat kotak masuk &rarr;</a>
    </div>

    <div class="stat-card">
        <div class="stat-label">Jurnal & Paket</div>
        <div class="stat-value"><?= $stats['total_journals'] ?> / <?= $stats['total_packages'] ?></div>
        <span style="font-size: 0.75rem; color: var(--admin-muted);"><?= $stats['total_journals'] ?> Jurnal, <?= $stats['total_packages'] ?> Paket</span>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1.2fr 1fr; gap: 24px;">
    <!-- Recent Books Table -->
    <div class="table-card">
        <div class="table-toolbar">
            <h3 style="font-size: 1.125rem; color: var(--admin-primary);">Buku Terakhir Ditambahkan</h3>
            <a href="/admin/buku" class="btn btn-sm btn-outline">Semua Buku &rarr;</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentBooks)): ?>
                    <?php foreach ($recentBooks as $b): ?>
                        <tr>
                            <td>
                                <strong><?= Security::e(Format::truncate($b['title'], 40)) ?></strong><br>
                                <span style="font-size: 0.75rem; color: var(--admin-muted);"><?= Security::e($b['author_names'] ?? '-') ?></span>
                            </td>
                            <td><?= Security::e($b['category_name'] ?? 'Umum') ?></td>
                            <td>
                                <span class="badge badge-<?= $b['status'] ?>">
                                    <?= ucfirst($b['status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="/admin/buku/edit/<?= $b['id'] ?>" class="btn btn-sm btn-outline" style="padding: 4px 10px; font-size: 0.75rem;">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada buku.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Recent Messages -->
    <div class="table-card">
        <div class="table-toolbar">
            <h3 style="font-size: 1.125rem; color: var(--admin-primary);">Pesan Masuk Terbaru</h3>
            <a href="/admin/pesan" class="btn btn-sm btn-outline">Semua Pesan &rarr;</a>
        </div>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Pengirim</th>
                    <th>Subjek</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recentMessages)): ?>
                    <?php foreach ($recentMessages as $msg): ?>
                        <tr>
                            <td>
                                <strong><?= Security::e($msg['name']) ?></strong><br>
                                <span style="font-size: 0.75rem; color: var(--admin-muted);"><?= Security::e($msg['email'] ?: $msg['phone']) ?></span>
                            </td>
                            <td>
                                <a href="/admin/pesan/<?= $msg['id'] ?>" style="color: var(--admin-primary); font-weight: 500;">
                                    <?= Security::e(Format::truncate($msg['subject'], 30)) ?>
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-<?= $msg['status'] === 'new' ? 'new' : 'muted' ?>">
                                    <?= $msg['status'] === 'new' ? 'Baru' : 'Dibaca' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--admin-muted); padding: 30px;">Belum ada pesan masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
