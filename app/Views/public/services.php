<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;

$siteName = $settings['site_name'] ?? 'Pustaka Cendekia Nusantara';
$whatsapp = $settings['whatsapp'] ?? '6281234567890';
?>
<div class="catalog-header">
    <div class="container text-center" style="text-align: center;">
        <span class="section-badge">Layanan Redaksi</span>
        <h1 class="section-title">Paket & Layanan Penerbitan Buku</h1>
        <p class="section-subtitle">Daftar paket penerbitan profesional ber-ISBN resmi yang dirancang untuk akademisi, guru, peneliti, dan komunitas literasi.</p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <!-- Packages Grid -->
        <div class="packages-grid">
            <?php foreach ($packages as $pkg): ?>
                <?php 
                    $features = is_string($pkg['features_json']) ? json_decode($pkg['features_json'], true) : ($pkg['features_json'] ?? []);
                ?>
                <div class="package-card <?= !empty($pkg['is_featured']) ? 'featured' : '' ?>">
                    <?php if (!empty($pkg['badge_text'])): ?>
                        <span class="package-badge"><?= Security::e($pkg['badge_text']) ?></span>
                    <?php endif; ?>

                    <div class="package-header">
                        <h3 class="package-name"><?= Security::e($pkg['name']) ?></h3>
                        <p class="package-desc"><?= Security::e($pkg['short_description'] ?? '') ?></p>
                    </div>

                    <div class="package-price-wrap">
                        <div class="package-price"><?= Format::rupiah($pkg['price']) ?></div>
                        <span class="package-price-sub">per paket penerbitan</span>
                    </div>

                    <ul class="package-features">
                        <?php if (is_array($features)): ?>
                            <?php foreach ($features as $feat): ?>
                                <li>
                                    <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    <span><?= Security::e($feat) ?></span>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>

                    <a href="<?= Format::whatsappUrl($whatsapp, 'Halo Redaksi ' . $siteName . ', saya tertarik dengan paket: ' . $pkg['name'] . '. Mohon panduan langkah selanjutnya.') ?>" target="_blank" rel="noopener noreferrer" class="btn <?= !empty($pkg['is_featured']) ? 'btn-primary' : 'btn-outline' ?> btn-full">
                        Pilih Paket Penerbitan Ini
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Prosedur -->
        <div style="margin-top: 80px;">
            <div class="section-title-wrap">
                <span class="section-badge">Tata Cara</span>
                <h2 class="section-title">Alur Pengajuan & Penerbitan Naskah</h2>
                <p class="section-subtitle">Ikuti langkah mudah di bawah ini untuk memulai proses penerbitan karya Anda.</p>
            </div>

            <div class="steps-grid">
                <?php foreach ($steps as $index => $step): ?>
                    <div class="step-card">
                        <div class="step-number"><?= $index + 1 ?></div>
                        <h3 class="step-title"><?= Security::e($step['title']) ?></h3>
                        <p class="step-desc"><?= Security::e($step['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
