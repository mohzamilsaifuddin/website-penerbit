<?php

declare(strict_types=1);

use App\Helpers\Security;
use App\Helpers\Seo;
use App\Helpers\View;

View::startSection('head');
echo Seo::faqSchema($faqs);
View::endSection();
?>
<div class="catalog-header">
    <div class="container text-center" style="text-align: center;">
        <span class="section-badge">Tanya Jawab</span>
        <h1 class="section-title">Frequently Asked Questions (FAQ)</h1>
        <p class="section-subtitle">Temukan jawaban atas pertanyaan yang paling sering diajukan mengenai legalitas ISBN, prosedur penerbitan, dan distribusi buku.</p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container" style="max-width: 860px;">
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

        <div style="text-align: center; margin-top: 60px; background-color: var(--color-soft); border-radius: var(--radius-md); padding: 36px;">
            <h3 style="font-size: 1.35rem; margin-bottom: 8px;">Masih Memiliki Pertanyaan Lain?</h3>
            <p style="color: var(--color-muted); font-size: 0.9375rem; margin-bottom: 20px;">
                Tim redaksi kami selalu siap berdiskusi dan memberikan panduan gratis untuk rencana penerbitan buku Anda.
            </p>
            <a href="/kontak" class="btn btn-primary">Hubungi Tim Kami &rarr;</a>
        </div>
    </div>
</section>
