<?php

declare(strict_types=1);

use App\Helpers\Security;
use App\Helpers\Session;

$siteName = $settings['site_name'] ?? 'Pustaka Cendekia Nusantara';
$flash = Session::getFlash();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($meta_title) ?></title>
    <meta name="robots" content="noindex, nofollow">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin.css">
</head>
<body class="admin-login-wrapper">
    <div class="admin-login-card">
        <div class="login-header">
            <div class="logo-icon" style="margin-inline: auto; margin-bottom: 12px; width: 48px; height: 48px; font-size: 1.5rem;">P</div>
            <h1 style="font-size: 1.5rem; color: var(--admin-primary); margin-bottom: 4px;"><?= Security::e($siteName) ?></h1>
            <p style="font-size: 0.875rem; color: var(--admin-muted);">Masuk ke Panel Administrator</p>
        </div>

        <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-error" style="margin-bottom: 20px;">
                <span><?= Security::e($flash['error']) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success" style="margin-bottom: 20px;">
                <span><?= Security::e($flash['success']) ?></span>
            </div>
        <?php endif; ?>

        <form action="/admin/login" method="POST">
            <?= Security::csrfField() ?>

            <div class="form-group">
                <label for="adminEmail" class="form-label">Email Administrator</label>
                <input type="email" id="adminEmail" name="email" class="form-control" required placeholder="admin@penerbit.test" autofocus>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="adminPassword" class="form-label">Kata Sandi</label>
                <input type="password" id="adminPassword" name="password" class="form-control" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn btn-primary btn-full btn-lg">
                Masuk ke Dashboard
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; font-size: 0.8125rem;">
            <a href="/" style="color: var(--admin-muted);">&larr; Kembali ke Website Publik</a>
        </div>
    </div>
</body>
</html>
