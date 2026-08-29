<?php

declare(strict_types=1);

use App\Helpers\Security;

$siteName = $settings['site_name'] ?? 'Pustaka Cendekia Nusantara';
?>
<div class="catalog-header">
    <div class="container text-center" style="text-align: center;">
        <span class="section-badge">Tentang Kami</span>
        <h1 class="section-title">Profil & Legalitas Penerbit</h1>
        <p class="section-subtitle">Membangun ekosistem literasi yang bermartabat, ilmiah, dan berintegritas tinggi untuk kemajuan ilmu pengetahuan bangsa.</p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container" style="max-width: 900px;">
        <!-- Sejarah & Ringkasan -->
        <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 36px; margin-bottom: 40px; box-shadow: var(--shadow-sm);">
            <h2 style="font-size: 1.5rem; margin-bottom: 16px;">Sekilas Tentang <?= Security::e($siteName) ?></h2>
            <p style="font-size: 1rem; line-height: 1.8; color: var(--color-text); margin-bottom: 20px;">
                <?= nl2br(Security::e($settings['about_summary'] ?? 'Pustaka Cendekia Nusantara adalah lembaga penerbitan berbadan hukum yang didirikan untuk menjembatani gagasan, riset, dan karya intelektual para akademisi, peneliti, guru, dan penggiat literasi menjadi buku-buku berstandar nasional dan internasional.')) ?>
            </p>
            <p style="font-size: 1rem; line-height: 1.8; color: var(--color-text);">
                Kami meyakini bahwa setiap tulisan yang berbobot berhak mendapatkan perlakuan editorial terbaik, tata letak yang artistik, kejelasan legalitas ISBN, serta akses distribusi yang optimal.
            </p>
        </div>

        <!-- Visi & Misi -->
        <div style="display: grid; grid-template-columns: 1fr; gap: 24px; margin-bottom: 40px;">
            <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 32px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 1.35rem; margin-bottom: 12px; color: var(--color-primary);">Visi Kami</h3>
                <p style="font-size: 1rem; line-height: 1.7; color: var(--color-muted);">
                    <?= nl2br(Security::e($settings['vision_text'] ?? 'Menjadi lembaga penerbitan dan pengembang literasi terdepan di Indonesia yang berintegritas, berstandar mutu tinggi, serta adaptif terhadap transformasi digital ilmu pengetahuan.')) ?>
                </p>
            </div>

            <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 32px; box-shadow: var(--shadow-sm);">
                <h3 style="font-size: 1.35rem; margin-bottom: 12px; color: var(--color-primary);">Misi Utama</h3>
                <div style="font-size: 1rem; line-height: 1.8; color: var(--color-muted);">
                    <?= nl2br(Security::e($settings['mission_text'] ?? '1. Menyelenggarakan proses penerbitan profesional, cepat, dan terpercaya bagi seluruh kalangan akademisi dan pegiat literasi.')) ?>
                </div>
            </div>
        </div>

        <!-- Legalitas Resmi -->
        <div style="background-color: var(--color-accent-light); border: 1px solid rgba(212, 169, 79, 0.4); border-radius: var(--radius-md); padding: 32px; margin-bottom: 40px;">
            <h3 style="font-size: 1.35rem; margin-bottom: 12px; color: var(--color-primary);">Legalitas & Keanggotaan Resmi</h3>
            <p style="font-size: 0.9375rem; line-height: 1.7; color: var(--color-text);">
                <?= nl2br(Security::e($settings['legal_info'] ?? 'SK Kemenkumham RI: AHU-0012345.AH.01.01.Tahun 2024 | Anggota Luar Biasa IKAPI No: 412/DKI/2024 | NIB: 9120008471921')) ?>
            </p>
        </div>

        <!-- CTA -->
        <div style="text-align: center; padding-top: 20px;">
            <a href="/layanan" class="btn btn-primary btn-lg">Lihat Paket Penerbitan Buku &rarr;</a>
        </div>
    </div>
</section>
