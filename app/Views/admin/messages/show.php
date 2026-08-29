<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Detail Pesan Masuk</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Diterima pada <?= Format::indonesianDate($message['created_at'], true) ?>
        </p>
    </div>
    <a href="/admin/pesan" class="btn btn-outline btn-sm">&larr; Kembali ke Kotak Masuk</a>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
    <!-- Message Body -->
    <div class="form-card">
        <h2 style="font-size: 1.35rem; color: var(--admin-primary); margin-bottom: 16px;">
            <?= Security::e($message['subject']) ?>
        </h2>

        <div style="background-color: var(--admin-bg); border-radius: var(--radius-sm); padding: 24px; font-size: 1rem; line-height: 1.8; margin-bottom: 24px; white-space: pre-wrap;">
            <?= Security::e($message['message']) ?>
        </div>

        <?php if (!empty($message['email'])): ?>
            <a href="mailto:<?= Security::e($message['email']) ?>?subject=Re: <?= urlencode($message['subject']) ?>" class="btn btn-primary">
                Balas via Email &rarr;
            </a>
        <?php endif; ?>

        <?php if (!empty($message['phone'])): ?>
            <a href="<?= Format::whatsappUrl($message['phone'], 'Halo ' . $message['name'] . ', mengenai pesan Anda di redaksi: ' . $message['subject']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp" style="margin-left: 8px;">
                Balas via WhatsApp &rarr;
            </a>
        <?php endif; ?>
    </div>

    <!-- Sender Details & Status Action -->
    <div class="form-card">
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px;">Informasi Pengirim</h3>

        <div style="margin-bottom: 20px; font-size: 0.875rem;">
            <strong style="color: var(--admin-muted); display: block;">Nama:</strong>
            <span style="font-size: 1rem; font-weight: 600; color: var(--admin-primary);"><?= Security::e($message['name']) ?></span>
        </div>

        <div style="margin-bottom: 20px; font-size: 0.875rem;">
            <strong style="color: var(--admin-muted); display: block;">Email:</strong>
            <span><?= Security::e($message['email'] ?: '-') ?></span>
        </div>

        <div style="margin-bottom: 20px; font-size: 0.875rem;">
            <strong style="color: var(--admin-muted); display: block;">Telepon / WhatsApp:</strong>
            <span><?= Security::e($message['phone'] ?: '-') ?></span>
        </div>

        <div style="margin-bottom: 24px; font-size: 0.875rem;">
            <strong style="color: var(--admin-muted); display: block;">Status Saat Ini:</strong>
            <span class="badge badge-<?= $message['status'] === 'new' ? 'new' : ($message['status'] === 'read' ? 'published' : 'archived') ?>">
                <?= ucfirst($message['status']) ?>
            </span>
        </div>

        <!-- Status changer -->
        <form action="/admin/pesan/status/<?= $message['id'] ?>" method="POST">
            <?= Security::csrfField() ?>
            <label for="statusSelect" class="form-label">Ubah Status Pesan:</label>
            <select id="statusSelect" name="status" class="form-control" style="margin-bottom: 12px;">
                <option value="new" <?= $message['status'] === 'new' ? 'selected' : '' ?>>Baru (New)</option>
                <option value="read" <?= $message['status'] === 'read' ? 'selected' : '' ?>>Sudah Dibaca (Read)</option>
                <option value="archived" <?= $message['status'] === 'archived' ? 'selected' : '' ?>>Arsipkan (Archived)</option>
            </select>
            <button type="submit" class="btn btn-outline btn-full btn-sm">Update Status</button>
        </form>
    </div>
</div>
