<?php

declare(strict_types=1);

use App\Helpers\Security;

$siteName = $settings['site_name'] ?? 'Pustaka Cendekia Nusantara';
?>
<div class="catalog-header">
    <div class="container text-center" style="text-align: center;">
        <span class="section-badge">Publikasi Berkala</span>
        <h1 class="section-title">Jurnal Ilmiah & Akademik</h1>
        <p class="section-subtitle">Wadah diseminasi riset ilmiah orisinal terindeks nasional dan internasional yang diterbitkan bersama institusi mitra.</p>
    </div>
</div>

<section class="section" style="padding-top: 0;">
    <div class="container" style="max-width: 1000px;">
        <div style="display: flex; flex-direction: column; gap: 28px;">
            <?php foreach ($journals as $journal): ?>
                <div style="background-color: var(--color-surface); border: 1px solid var(--color-border); border-radius: var(--radius-md); padding: 32px; box-shadow: var(--shadow-sm); display: flex; flex-direction: column; gap: 20px;">
                    <div style="display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
                        <div>
                            <h2 style="font-size: 1.45rem; margin-bottom: 8px; color: var(--color-primary);">
                                <?= Security::e($journal['name']) ?>
                            </h2>
                            <div style="display: flex; gap: 12px; font-size: 0.8125rem; color: var(--color-muted); flex-wrap: wrap;">
                                <?php if (!empty($journal['e_issn'])): ?>
                                    <span>E-ISSN: <strong><?= Security::e($journal['e_issn']) ?></strong></span>
                                <?php endif; ?>
                                <?php if (!empty($journal['p_issn'])): ?>
                                    <span>• P-ISSN: <strong><?= Security::e($journal['p_issn']) ?></strong></span>
                                <?php endif; ?>
                                <?php if (!empty($journal['publication_period'])): ?>
                                    <span>• Terbit: <strong><?= Security::e($journal['publication_period']) ?></strong></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (!empty($journal['external_url'])): ?>
                            <a href="<?= Security::e($journal['external_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-primary">
                                Kunjungi Portal Jurnal (OJS) &rarr;
                            </a>
                        <?php endif; ?>
                    </div>

                    <p style="font-size: 0.9375rem; color: var(--color-text); line-height: 1.7;">
                        <?= nl2br(Security::e($journal['description'])) ?>
                    </p>

                    <?php if (!empty($journal['scope_text'])): ?>
                        <div style="background-color: var(--color-soft); border-radius: var(--radius-sm); padding: 16px 20px;">
                            <strong style="font-size: 0.875rem; color: var(--color-primary); display: block; margin-bottom: 4px;">Fokus & Cakupan Keilmuan (Scope):</strong>
                            <span style="font-size: 0.875rem; color: var(--color-muted);"><?= Security::e($journal['scope_text']) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
