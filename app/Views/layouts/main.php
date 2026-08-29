<?php

declare(strict_types=1);

use App\Helpers\Security;
use App\Helpers\Seo;
use App\Helpers\View;

$siteName = $siteSettings['site_name'] ?? 'Pustaka Cendekia Nusantara';
$defaultTitle = $siteSettings['default_meta_title'] ?? 'Penerbit Buku Ilmiah, Buku Ajar & Sastra Terpercaya';
$pageTitle = !empty($meta_title) ? $meta_title : $defaultTitle;
$metaDesc = !empty($meta_description) ? $meta_description : ($siteSettings['default_meta_description'] ?? 'Layanan penerbitan buku ber-ISBN resmi.');
$appUrl = rtrim($siteSettings['app_url'] ?? 'http://localhost:8000', '/');
$canonicalUrl = $appUrl . parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Security::e($pageTitle) ?></title>
    <meta name="description" content="<?= Security::e($metaDesc) ?>">
    <link rel="canonical" href="<?= Security::e($canonicalUrl) ?>">

    <!-- Open Graph / Social Meta -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= Security::e($canonicalUrl) ?>">
    <meta property="og:title" content="<?= Security::e($pageTitle) ?>">
    <meta property="og:description" content="<?= Security::e($metaDesc) ?>">
    <meta property="og:site_name" content="<?= Security::e($siteName) ?>">

    <!-- Google Fonts Playfair Display & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">

    <!-- Organization Structured Data -->
    <?= Seo::organizationSchema($siteSettings ?? [], $appUrl) ?>

    <?= View::yieldSection('head') ?>
</head>
<body>
    <!-- Header Navigation Component -->
    <?php View::component('header', ['currentPage' => $currentPage ?? 'home', 'siteSettings' => $siteSettings ?? []]); ?>

    <!-- Flash Alert Messages -->
    <div class="container" style="margin-top: 20px;">
        <?php View::component('alerts', ['flash' => $flash ?? []]); ?>
    </div>

    <!-- Main View Content -->
    <main id="mainContent">
        <?= $content ?>
    </main>

    <!-- Footer Component -->
    <?php View::component('footer', ['siteSettings' => $siteSettings ?? []]); ?>

    <!-- Core Public JS -->
    <script src="/assets/js/main.js" defer></script>
    <?= View::yieldSection('scripts') ?>
</body>
</html>
