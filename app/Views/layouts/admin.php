<?php

declare(strict_types=1);

use App\Helpers\Security;
use App\Helpers\View;

$siteName = $siteSettings['site_name'] ?? 'Pustaka Cendekia Nusantara';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($meta_title ?? 'Panel Administrator') ?></title>
    <!-- Noindex for admin pages -->
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/admin.css">

    <?= View::yieldSection('head') ?>
</head>
<body class="admin-body">
    <!-- Admin Sidebar Component -->
    <?php View::component('admin_sidebar', [
        'currentPage' => $currentPage ?? 'dashboard',
        'siteSettings' => $siteSettings ?? []
    ]); ?>

    <!-- Main Content Area -->
    <div class="admin-main">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div style="display:flex; align-items:center; gap: 12px;">
                <span style="font-weight:600; color:var(--admin-primary); font-size: 0.9375rem;">
                    <?= Security::e($siteName) ?>
                </span>
            </div>
            <div style="display:flex; align-items:center; gap: 16px;">
                <a href="/" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline">
                    Lihat Website Publik &rarr;
                </a>
            </div>
        </header>

        <!-- Dynamic Content Body -->
        <main class="admin-content">
            <!-- Flash Message -->
            <?php View::component('alerts', ['flash' => $flash ?? []]); ?>

            <?= $content ?>
        </main>
    </div>

    <!-- Admin JS -->
    <script src="/assets/js/admin.js" defer></script>
    <?= View::yieldSection('scripts') ?>
</body>
</html>
