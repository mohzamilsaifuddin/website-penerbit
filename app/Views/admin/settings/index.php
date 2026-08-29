<?php

declare(strict_types=1);

use App\Helpers\Security;
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Pengaturan Situs & SEO</h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            Kelola nama penerbit, kontak WhatsApp, alamat fisik, teks hero, dan metadata pencarian SEO global.
        </p>
    </div>
</div>

<div class="form-card" style="max-width: 860px;">
    <form action="/admin/pengaturan" method="POST" enctype="multipart/form-data">
        <?= Security::csrfField() ?>

        <!-- 1. Identitas Penerbit -->
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 8px;">
            1. Identitas & Kontak Penerbit
        </h3>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="siteName" class="form-label">Nama Lembaga Penerbit *</label>
                <input type="text" id="siteName" name="site_name" class="form-control" value="<?= Security::e($settings['site_name'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="tagline" class="form-label">Tagline Penerbit</label>
                <input type="text" id="tagline" name="tagline" class="form-control" value="<?= Security::e($settings['tagline'] ?? '') ?>">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="waNumber" class="form-label">Nomor WhatsApp Redaksi (Pemesanan & Konsultasi) *</label>
                <input type="text" id="waNumber" name="whatsapp" class="form-control" value="<?= Security::e($settings['whatsapp'] ?? '') ?>" required placeholder="6281234567890">
                <span style="font-size: 0.75rem; color: var(--admin-muted);">Format internasional tanpa tanda '+' (contoh: 6281234567890).</span>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email Redaksi *</label>
                <input type="email" id="email" name="email" class="form-control" value="<?= Security::e($settings['email'] ?? '') ?>" required placeholder="redaksi@domain.id">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="phone" class="form-label">Telepon Kantor</label>
                <input type="text" id="phone" name="phone" class="form-control" value="<?= Security::e($settings['phone'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="instagram" class="form-label">Instagram URL</label>
                <input type="url" id="instagram" name="instagram_url" class="form-control" value="<?= Security::e($settings['instagram_url'] ?? '') ?>" placeholder="https://instagram.com/penerbit">
            </div>
        </div>

        <div class="form-group">
            <label for="address" class="form-label">Alamat Kantor Fisik *</label>
            <textarea id="address" name="address" class="form-control" rows="2" required><?= Security::e($settings['address'] ?? '') ?></textarea>
        </div>

        <!-- 2. Konten Beranda & Profil -->
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-top: 32px; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 8px;">
            2. Konten Beranda & Profil
        </h3>

        <div class="form-group">
            <label for="heroTitle" class="form-label">Judul Utama Hero Beranda (H1) *</label>
            <input type="text" id="heroTitle" name="hero_title" class="form-control" value="<?= Security::e($settings['hero_title'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="heroSubtitle" class="form-label">Subjudul Hero Beranda *</label>
            <textarea id="heroSubtitle" name="hero_subtitle" class="form-control" rows="2" required><?= Security::e($settings['hero_subtitle'] ?? '') ?></textarea>
        </div>

        <div class="form-group">
            <label for="aboutSummary" class="form-label">Ringkasan Profil (Tentang Kami) *</label>
            <textarea id="aboutSummary" name="about_summary" class="form-control" rows="3" required><?= Security::e($settings['about_summary'] ?? '') ?></textarea>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="vision" class="form-label">Visi Lembaga</label>
                <textarea id="vision" name="vision_text" class="form-control" rows="4"><?= Security::e($settings['vision_text'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label for="mission" class="form-label">Misi Lembaga</label>
                <textarea id="mission" name="mission_text" class="form-control" rows="4"><?= Security::e($settings['mission_text'] ?? '') ?></textarea>
            </div>
        </div>

        <div class="form-group">
            <label for="legal" class="form-label">Informasi Legalitas & Izin Usaha</label>
            <input type="text" id="legal" name="legal_info" class="form-control" value="<?= Security::e($settings['legal_info'] ?? '') ?>" placeholder="SK Kemenkumham, IKAPI, NIB...">
        </div>

        <!-- 3. Optimasi SEO Global -->
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-top: 32px; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 8px;">
            3. Optimasi SEO Mesin Pencari (Google)
        </h3>

        <div class="form-group">
            <label for="metaTitle" class="form-label">Default Meta Title *</label>
            <input type="text" id="metaTitle" name="default_meta_title" class="form-control" value="<?= Security::e($settings['default_meta_title'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="metaDesc" class="form-label">Default Meta Description *</label>
            <textarea id="metaDesc" name="default_meta_description" class="form-control" rows="2" required><?= Security::e($settings['default_meta_description'] ?? '') ?></textarea>
        </div>

        <div style="margin-top: 32px;">
            <button type="submit" class="btn btn-primary btn-lg">
                Simpan Semua Pengaturan
            </button>
        </div>
    </form>
</div>
