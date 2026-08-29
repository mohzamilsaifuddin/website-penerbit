<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
use App\Helpers\View;

$siteName = $settings['site_name'] ?? 'Pustaka Cendekia Nusantara';
$whatsapp = $settings['whatsapp'] ?? '6281234567890';
?>

<!-- 1. Hero Section -->
<section class="hero-section">
    <div class="container hero-grid">
        <div>
            <div class="hero-badge">
                <span>✦</span> Penerbit Nasional Ber-ISBN Resmi
            </div>
            <h1 class="hero-title">
                <?= Security::e($settings['hero_title'] ?? 'Menerbitkan Karya Berkualitas, Menyebarkan Cahaya Ilmu') ?>
            </h1>
            <p class="hero-subtitle">
                <?= Security::e($settings['hero_subtitle'] ?? 'Layanan penerbitan buku ajar, monograf riset, jurnal terindeks, dan buku sastra dengan proses cepat, transparan, dan legalitas resmi.') ?>
            </p>
            <div class="hero-cta-group">
                <a href="/katalog" class="btn btn-accent btn-lg">Jelajahi Katalog Buku</a>
                <a href="/layanan" class="btn btn-outline-white btn-lg">Pilihan Paket Terbit</a>
            </div>
        </div>

        <div class="hero-card-showcase">
            <div style="text-align: center; margin-bottom: 24px;">
                <span style="font-size: 0.8125rem; text-transform: uppercase; letter-spacing: 0.08em; color: var(--color-accent);">Dedikasi Mutu & Integritas</span>
                <h3 style="color: #ffffff; font-size: 1.35rem; margin-top: 6px;">Ekosistem Publikasi Ilmiah</h3>
            </div>
            <div class="hero-stats-grid">
                <div class="hero-stat-item">
                    <h3>500+</h3>
                    <p>Judul Buku Terbit</p>
                </div>
                <div class="hero-stat-item">
                    <h3>100%</h3>
                    <p>ISBN Terverifikasi</p>
                </div>
                <div class="hero-stat-item">
                    <h3>14 Hari</h3>
                    <p>Proses Standar</p>
                </div>
            </div>
            <div style="margin-top: 24px; text-align: center; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.1);">
                <p style="font-size: 0.8125rem; color: rgba(255,255,255,0.7);">Telah dipercaya oleh dosen dan peneliti dari berbagai perguruan tinggi nasional.</p>
            </div>
        </div>
    </div>
</section>

<!-- 2. Nilai Layanan (3 Poin Pokok) -->
<section class="section" style="background-color: var(--color-surface); border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <div class="section-title-wrap">
            <span class="section-badge">Keunggulan Layanan</span>
            <h2 class="section-title">Mengapa Memilih Kami?</h2>
            <p class="section-subtitle">Komitmen kami adalah menghadirkan standar penerbitan terbaik yang mempermudah perjalanan karya Anda dari draf naskah hingga ke tangan pembaca.</p>
        </div>

        <div class="value-grid">
            <div class="value-card">
                <div class="value-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg>
                </div>
                <h3>Legalitas Resmi ISBN & HKI</h3>
                <p>Seluruh penerbitan buku terdaftar resmi di Perpustakaan Nasional Republik Indonesia dan kami membantu pendaftaran Hak Kekayaan Intelektual (HKI) Kemenkumham.</p>
            </div>

            <div class="value-card">
                <div class="value-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5"></circle><circle cx="17.5" cy="10.5" r=".5"></circle><circle cx="8.5" cy="7.5" r=".5"></circle><circle cx="6.5" cy="12.5" r=".5"></circle><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"></path></svg>
                </div>
                <h3>Desain & Tata Letak Elegan</h3>
                <p>Tim layout dan desainer grafis berpengalaman kami memastikan tata letak naskah rapi sesuai standar UNESCO dan sampul buku memiliki daya tarik visual tinggi.</p>
            </div>

            <div class="value-card">
                <div class="value-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path></svg>
                </div>
                <h3>Distribusi & Promosi Luas</h3>
                <p>Karya Anda tidak hanya dicetak dalam kualitas prima, namun juga dipromosikan ke katalog digital nasional, marketplace resmi, dan jaringan perpustakaan mitra.</p>
            </div>
        </div>
    </div>
</section>

<!-- 3. Buku Pilihan / Terbaru -->
<section class="section">
    <div class="container">
        <div style="display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 40px; flex-wrap: wrap; gap: 16px;">
            <div>
                <span class="section-badge">Koleksi Terkini</span>
                <h2 class="section-title" style="margin-bottom: 0;">Buku Pilihan & Terbitan Terbaru</h2>
            </div>
            <a href="/katalog" class="btn btn-outline">Lihat Semua Katalog &rarr;</a>
        </div>

        <div class="books-grid">
            <?php foreach ($featuredBooks as $book): ?>
                <?php View::component('book_card', ['book' => $book]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. Paket Penerbitan Ringkas -->
<section class="section" style="background-color: var(--color-soft); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <div class="section-title-wrap">
            <span class="section-badge">Paket Penerbitan</span>
            <h2 class="section-title">Pilihan Paket Sesuai Kebutuhan</h2>
            <p class="section-subtitle">Tersedia paket hemat untuk penulis pemula hingga paket akademik lengkap untuk syarat kenaikan jabatan dosen (KUM).</p>
        </div>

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
                        <span class="package-price-sub">per paket lengkap</span>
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

                    <a href="<?= Format::whatsappUrl($whatsapp, 'Halo Redaksi ' . $siteName . ', saya ingin konsultasi mengenai ' . $pkg['name'] . '.') ?>" target="_blank" rel="noopener noreferrer" class="btn <?= !empty($pkg['is_featured']) ? 'btn-primary' : 'btn-outline' ?> btn-full">
                        Pilih Paket Ini
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 36px;">
            <a href="/layanan" class="btn btn-outline">Lihat Detail Semua Fasilitas Paket &rarr;</a>
        </div>
    </div>
</section>

<!-- 5. Alur / Prosedur Penerbitan -->
<section class="section">
    <div class="container">
        <div class="section-title-wrap">
            <span class="section-badge">Alur Kerja</span>
            <h2 class="section-title">6 Langkah Mudah Menerbitkan Buku</h2>
            <p class="section-subtitle">Proses yang sistematis, transparan, dan terukur dari pengiriman draf naskah hingga buku resmi ber-ISBN siap edar.</p>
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
</section>

<!-- 6. Testimoni Penulis -->
<section class="section" style="background-color: var(--color-soft); border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border);">
    <div class="container">
        <div class="section-title-wrap">
            <span class="section-badge">Pengalaman Penulis</span>
            <h2 class="section-title">Apa Kata Para Penulis?</h2>
            <p class="section-subtitle">Testimoni nyata dari akademisi, dosen, dan praktisi yang telah mempercayakan penerbitan karya mereka kepada kami.</p>
        </div>

        <div class="testimonials-grid">
            <?php foreach ($testimonials as $testi): ?>
                <div class="testimonial-card">
                    <p class="testimonial-quote">“<?= Security::e($testi['quote_text']) ?>”</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">
                            <?= mb_substr(Security::e($testi['person_name']), 0, 1) ?>
                        </div>
                        <div>
                            <div class="testimonial-name"><?= Security::e($testi['person_name']) ?></div>
                            <div class="testimonial-role"><?= Security::e($testi['person_role'] ?? 'Penulis') ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 7. Mitra & Lembaga -->
<section class="section">
    <div class="container">
        <div class="section-title-wrap" style="margin-bottom: 32px;">
            <span class="section-badge">Jaringan Kolaborasi</span>
            <h2 class="section-title">Mitra & Lembaga Terafiliasi</h2>
        </div>

        <div class="partners-grid">
            <?php foreach ($partners as $partner): ?>
                <?php if (!empty($partner['website_url'])): ?>
                    <a href="<?= Security::e($partner['website_url']) ?>" target="_blank" rel="noopener noreferrer" class="partner-card">
                        <?= Security::e($partner['name']) ?>
                    </a>
                <?php else: ?>
                    <div class="partner-card">
                        <?= Security::e($partner['name']) ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 8. FAQ Ringkas -->
<section class="section" style="background-color: var(--color-surface); border-top: 1px solid var(--color-border);">
    <div class="container">
        <div class="section-title-wrap">
            <span class="section-badge">Pusat Bantuan</span>
            <h2 class="section-title">Pertanyaan yang Sering Diajukan</h2>
            <p class="section-subtitle">Temukan jawaban cepat seputar legalitas ISBN, royalti, prosedur pengiriman naskah, dan pencetakan buku.</p>
        </div>

        <div class="faq-list">
            <?php foreach ($faqs as $faq): ?>
                <div class="faq-item">
                    <button class="faq-question-btn" type="button" aria-expanded="false">
                        <span><?= Security::e($faq['question']) ?></span>
                        <span class="faq-icon" aria-hidden="true">&darr;</span>
                    </button>
                    <div class="faq-answer">
                        <p><?= nl2br(Security::e($faq['answer'])) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div style="text-align: center; margin-top: 36px;">
            <a href="/faq" class="btn btn-outline">Lihat Semua Tanya Jawab (FAQ) &rarr;</a>
        </div>
    </div>
</section>

<!-- 9. Final CTA -->
<section class="section" style="background: linear-gradient(135deg, var(--color-primary), #1a4234); color: #ffffff; text-align: center;">
    <div class="container" style="max-width: 760px;">
        <h2 style="color: #ffffff; font-size: 2.25rem; margin-bottom: 16px;">Siap Menerbitkan Naskah Anda?</h2>
        <p style="color: rgba(255,255,255,0.85); font-size: 1.125rem; margin-bottom: 32px;">
            Konsultasikan ide buku Anda bersama tim redaksi kami. Kami siap mendampingi Anda hingga karya ber-ISBN resmi terbit dan dibaca masyarakat.
        </p>
        <div style="display:flex; justify-content:center; gap: 16px; flex-wrap: wrap;">
            <a href="<?= Format::whatsappUrl($whatsapp, 'Halo Redaksi ' . $siteName . ', saya ingin konsultasi penerbitan naskah saya.') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-lg">
                Konsultasi via WhatsApp
            </a>
            <a href="/kontak" class="btn btn-outline-white btn-lg">Kirim Pesan Melalui Formulir</a>
        </div>
    </div>
</section>
