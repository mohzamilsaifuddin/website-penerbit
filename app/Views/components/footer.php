<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;

$siteName = $siteSettings['site_name'] ?? 'Pustaka Cendekia Nusantara';
$email = $siteSettings['email'] ?? 'redaksi@pustakacendekia.id';
$phone = $siteSettings['phone'] ?? '(021) 7890-1234';
$whatsapp = $siteSettings['whatsapp'] ?? '6281234567890';
$address = $siteSettings['address'] ?? 'Jakarta, Indonesia';
?>
<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Col 1: About -->
            <div class="footer-about">
                <div class="logo-brand" style="margin-bottom: 12px;">
                    <div class="logo-icon" style="background: var(--color-accent); color: var(--color-primary);">P</div>
                    <div class="logo-text">
                        <span class="logo-title" style="color: #ffffff;"><?= Security::e($siteName) ?></span>
                        <span class="logo-subtitle" style="color: var(--color-accent);">Penerbit Nasional</span>
                    </div>
                </div>
                <p>
                    <?= Security::e($siteSettings['about_summary'] ?? 'Lembaga penerbitan resmi berstandar nasional yang mendampingi para akademisi, peneliti, dan penulis dalam mempublikasikan karya berkualitas ber-ISBN resmi.') ?>
                </p>
                <div style="margin-top: 18px;">
                    <span style="display:inline-block; padding: 4px 10px; background: rgba(255,255,255,0.1); border-radius: 4px; font-size: 0.75rem; color: var(--color-accent);">
                        Anggota Resmi IKAPI
                    </span>
                </div>
            </div>

            <!-- Col 2: Navigasi -->
            <div>
                <h4 class="footer-title">Navigasi Utama</h4>
                <ul class="footer-links">
                    <li><a href="/">Beranda</a></li>
                    <li><a href="/profil">Profil & Legalitas</a></li>
                    <li><a href="/katalog">Katalog Buku</a></li>
                    <li><a href="/layanan">Paket Penerbitan</a></li>
                    <li><a href="/jurnal">Jurnal Ilmiah</a></li>
                    <li><a href="/faq">Tanya Jawab (FAQ)</a></li>
                </ul>
            </div>

            <!-- Col 3: Kategori Buku -->
            <div>
                <h4 class="footer-title">Koleksi Terbitan</h4>
                <ul class="footer-links">
                    <li><a href="/katalog?kategori=pendidikan-dan-referensi">Pendidikan & Referensi</a></li>
                    <li><a href="/katalog?kategori=sains-dan-teknologi">Sains & Teknologi</a></li>
                    <li><a href="/katalog?kategori=sosial-dan-humaniora">Sosial & Humaniora</a></li>
                    <li><a href="/katalog?kategori=manajemen-dan-bisnis">Manajemen & Bisnis</a></li>
                    <li><a href="/katalog?kategori=agama-dan-filsafat">Agama & Filsafat</a></li>
                    <li><a href="/katalog?kategori=sastra-dan-fiksi">Sastra & Fiksi</a></li>
                </ul>
            </div>

            <!-- Col 4: Kontak & Jam Operasional -->
            <div>
                <h4 class="footer-title">Kontak Redaksi</h4>
                <ul class="footer-contact-info">
                    <li>
                        <strong>Alamat:</strong><br>
                        <?= Security::e($address) ?>
                    </li>
                    <li>
                        <strong>Email:</strong><br>
                        <a href="mailto:<?= Security::e($email) ?>" style="color: #ffffff; text-decoration: underline;"><?= Security::e($email) ?></a>
                    </li>
                    <li>
                        <strong>WhatsApp Redaksi:</strong><br>
                        <a href="<?= Format::whatsappUrl($whatsapp, 'Halo Redaksi ' . $siteName . ', saya ingin konsultasi naskah buku.') ?>" target="_blank" rel="noopener noreferrer" style="color: var(--color-accent); font-weight: 600;">
                            +<?= Security::e($whatsapp) ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= Security::e($siteName) ?>. Seluruh Hak Cipta Dilindungi Undang-Undang.</p>
        </div>
    </div>
</footer>
