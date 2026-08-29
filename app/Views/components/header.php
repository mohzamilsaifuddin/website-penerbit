<?php

declare(strict_types=1);

use App\Helpers\Security;

$current = $currentPage ?? 'home';
$siteName = $siteSettings['site_name'] ?? 'Pustaka Cendekia Nusantara';
$tagline = $siteSettings['tagline'] ?? 'Penerbit Karya Ilmiah & Akademik';
?>
<header class="site-header">
    <div class="container header-container">
        <!-- Logo -->
        <a href="/" class="logo-brand" aria-label="<?= Security::e($siteName) ?> - Beranda">
            <div class="logo-icon" aria-hidden="true">P</div>
            <div class="logo-text">
                <span class="logo-title"><?= Security::e($siteName) ?></span>
                <span class="logo-subtitle">Penerbit Resmi</span>
            </div>
        </a>

        <!-- Desktop Navigation -->
        <nav class="main-nav" aria-label="Navigasi Utama">
            <ul class="nav-menu">
                <li><a href="/" class="nav-link <?= $current === 'home' ? 'active' : '' ?>">Beranda</a></li>
                <li><a href="/profil" class="nav-link <?= $current === 'profil' ? 'active' : '' ?>">Profil</a></li>
                <li><a href="/katalog" class="nav-link <?= $current === 'katalog' ? 'active' : '' ?>">Katalog</a></li>
                <li><a href="/layanan" class="nav-link <?= $current === 'layanan' ? 'active' : '' ?>">Layanan</a></li>
                <li><a href="/jurnal" class="nav-link <?= $current === 'jurnal' ? 'active' : '' ?>">Jurnal</a></li>
                <li><a href="/faq" class="nav-link <?= $current === 'faq' ? 'active' : '' ?>">FAQ</a></li>
                <li><a href="/kontak" class="nav-link <?= $current === 'kontak' ? 'active' : '' ?>">Kontak</a></li>
            </ul>
        </nav>

        <!-- CTA Action -->
        <div class="header-actions">
            <a href="/layanan" class="btn btn-sm btn-primary">Kirim Naskah</a>
        </div>

        <!-- Mobile Menu Hamburger Button -->
        <button id="mobileMenuToggle" class="menu-toggle-btn" aria-label="Buka Menu Navigasi" aria-expanded="false" aria-controls="mobileDrawer">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>

<!-- Mobile Navigation Drawer -->
<div id="mobileDrawer" class="mobile-drawer" aria-hidden="true">
    <div class="mobile-drawer-content">
        <div class="mobile-drawer-header">
            <div class="logo-brand">
                <div class="logo-icon">P</div>
                <div class="logo-text">
                    <span class="logo-title"><?= Security::e($siteName) ?></span>
                </div>
            </div>
            <button id="closeDrawer" class="btn btn-sm btn-outline" aria-label="Tutup Menu">&times;</button>
        </div>

        <ul class="mobile-nav-list">
            <li><a href="/" class="mobile-nav-link">Beranda</a></li>
            <li><a href="/profil" class="mobile-nav-link">Profil</a></li>
            <li><a href="/katalog" class="mobile-nav-link">Katalog</a></li>
            <li><a href="/layanan" class="mobile-nav-link">Layanan Penerbitan</a></li>
            <li><a href="/jurnal" class="mobile-nav-link">Jurnal Ilmiah</a></li>
            <li><a href="/faq" class="mobile-nav-link">FAQ & Tanya Jawab</a></li>
            <li><a href="/kontak" class="mobile-nav-link">Kontak Redaksi</a></li>
        </ul>

        <div style="margin-top:auto;">
            <a href="/layanan" class="btn btn-primary btn-full" style="margin-bottom: 12px;">Kirim Naskah</a>
            <a href="/admin/login" class="btn btn-outline btn-full btn-sm">Panel Admin</a>
        </div>
    </div>
</div>
