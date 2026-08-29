<?php

declare(strict_types=1);

use App\Helpers\Format;
use App\Helpers\Security;
use App\Helpers\Session;

$siteName = $settings['site_name'] ?? 'Pustaka Cendekia Nusantara';
$email = $settings['email'] ?? 'redaksi@pustakacendekia.id';
$phone = $settings['phone'] ?? '(021) 7890-1234';
$whatsapp = $settings['whatsapp'] ?? '6281234567890';
$address = $settings['address'] ?? 'Jakarta, Indonesia';

$oldInput = Session::getFlash()['old_input'] ?? [];
?>
<div class="catalog-header">
    <div class="container text-center" style="text-align: center;">
        <span class="section-badge">Hubungi Redaksi</span>
        <h1 class="section-title">Kontak & Konsultasi Naskah</h1>
        <p class="section-subtitle">Sampaikan pertanyaan, ajukan draf naskah buku, atau jalin kerja sama publikasi institusi bersama kami.</p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container">
        <div class="contact-grid">
            <!-- Information Card -->
            <div>
                <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 32px; box-shadow: var(--shadow-sm); margin-bottom: 24px;">
                    <h3 style="font-size: 1.35rem; margin-bottom: 20px;">Kantor Redaksi</h3>

                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <div>
                            <span style="font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; color: var(--color-accent-hover); display: block; margin-bottom: 4px;">Alamat Fisik</span>
                            <p style="font-size: 0.9375rem; color: var(--color-text); line-height: 1.6;">
                                <?= Security::e($address) ?>
                            </p>
                        </div>

                        <div>
                            <span style="font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; color: var(--color-accent-hover); display: block; margin-bottom: 4px;">Email Redaksi</span>
                            <a href="mailto:<?= Security::e($email) ?>" style="font-size: 0.9375rem; font-weight: 600;">
                                <?= Security::e($email) ?>
                            </a>
                        </div>

                        <div>
                            <span style="font-size: 0.8125rem; font-weight: 700; text-transform: uppercase; color: var(--color-accent-hover); display: block; margin-bottom: 4px;">Telepon Kantor</span>
                            <p style="font-size: 0.9375rem; color: var(--color-text);">
                                <?= Security::e($phone) ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Direct WhatsApp Box -->
                <div style="background: linear-gradient(135deg, #12372a, #1a4234); color: #ffffff; border-radius: var(--radius-md); padding: 28px; text-align: center;">
                    <h4 style="color: #ffffff; font-size: 1.125rem; margin-bottom: 8px;">Butuh Respon Cepat?</h4>
                    <p style="font-size: 0.875rem; color: rgba(255,255,255,0.8); margin-bottom: 18px;">
                        Hubungi staf layanan penulis kami via WhatsApp langsung untuk diskusi cepat seputar naskah dan estimasi biaya.
                    </p>
                    <a href="<?= Format::whatsappUrl($whatsapp, 'Halo Redaksi ' . $siteName . ', saya ingin konsultasi penerbitan buku.') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-full">
                        Chat WhatsApp Sekarang
                    </a>
                </div>
            </div>

            <!-- Contact Form -->
            <div>
                <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 36px; box-shadow: var(--shadow-card);">
                    <h3 style="font-size: 1.35rem; margin-bottom: 8px;">Kirim Pesan atau Pertanyaan</h3>
                    <p style="font-size: 0.875rem; color: var(--color-muted); margin-bottom: 24px;">
                        Silakan lengkapi formulir di bawah ini. Tim kami akan merespon dalam waktu maksimal 1x24 jam kerja.
                    </p>

                    <form action="/kontak" method="POST">
                        <?= Security::csrfField() ?>

                        <div class="form-group">
                            <label for="contactName" class="form-label">Nama Lengkap *</label>
                            <input type="text" id="contactName" name="name" class="form-control" value="<?= Security::e($oldInput['name'] ?? '') ?>" required placeholder="Contoh: Dr. Budi Santoso, M.Si.">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div class="form-group">
                                <label for="contactEmail" class="form-label">Alamat Email</label>
                                <input type="email" id="contactEmail" name="email" class="form-control" value="<?= Security::e($oldInput['email'] ?? '') ?>" placeholder="nama@email.com">
                            </div>
                            <div class="form-group">
                                <label for="contactPhone" class="form-label">Nomor WhatsApp / HP</label>
                                <input type="tel" id="contactPhone" name="phone" class="form-control" value="<?= Security::e($oldInput['phone'] ?? '') ?>" placeholder="08123456789">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contactSubject" class="form-label">Subjek / Topik Pesan *</label>
                            <input type="text" id="contactSubject" name="subject" class="form-control" value="<?= Security::e($oldInput['subject'] ?? '') ?>" required placeholder="Misal: Konsultasi Penerbitan Buku Ajar">
                        </div>

                        <div class="form-group">
                            <label for="contactMessage" class="form-label">Isi Pesan / Sinopsis Singkat *</label>
                            <textarea id="contactMessage" name="message" class="form-control" rows="5" required placeholder="Jelaskan pertanyaan atau deskripsi naskah yang ingin Anda konsultasikan..."><?= Security::e($oldInput['message'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-full btn-lg">
                            Kirimkan Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
