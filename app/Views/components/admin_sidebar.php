<?php

declare(strict_types=1);

use App\Helpers\Security;
use App\Repositories\ContactMessageRepository;

$current = $currentPage ?? 'dashboard';
$user = \App\Helpers\Session::get('auth_user');
$unreadCount = (new ContactMessageRepository())->countUnread();
?>
<aside class="admin-sidebar">
    <div class="admin-brand">
        <div class="admin-brand-icon">P</div>
        <div>
            <h3 style="font-size: 1rem; color: #ffffff; margin: 0; line-height: 1.2;">Pustaka Cendekia</h3>
            <span style="font-size: 0.75rem; color: var(--admin-accent);">Panel Administrator</span>
        </div>
    </div>

    <ul class="admin-nav">
        <li class="admin-nav-item <?= $current === 'dashboard' ? 'active' : '' ?>">
            <a href="/admin">
                Dashboard
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'books' ? 'active' : '' ?>">
            <a href="/admin/buku">
                Katalog Buku
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'categories' ? 'active' : '' ?>">
            <a href="/admin/kategori">
                Kategori Buku
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'authors' ? 'active' : '' ?>">
            <a href="/admin/penulis">
                Penulis & Editor
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'packages' ? 'active' : '' ?>">
            <a href="/admin/paket">
                Paket Penerbitan
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'journals' ? 'active' : '' ?>">
            <a href="/admin/jurnal">
                Jurnal Ilmiah
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'steps' ? 'active' : '' ?>">
            <a href="/admin/prosedur">
                Alur Prosedur
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'testimonials' ? 'active' : '' ?>">
            <a href="/admin/testimoni">
                Testimoni
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'partners' ? 'active' : '' ?>">
            <a href="/admin/mitra">
                Mitra & Institusi
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'faqs' ? 'active' : '' ?>">
            <a href="/admin/faq">
                Tanya Jawab (FAQ)
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'messages' ? 'active' : '' ?>">
            <a href="/admin/pesan">
                Pesan Masuk
                <?php if ($unreadCount > 0): ?>
                    <span class="admin-nav-badge"><?= $unreadCount ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="admin-nav-item <?= $current === 'settings' ? 'active' : '' ?>">
            <a href="/admin/pengaturan">
                Pengaturan Situs & SEO
            </a>
        </li>
    </ul>

    <div class="admin-user-box">
        <div class="admin-user-info">
            <span class="admin-user-name"><?= Security::e($user['name'] ?? 'Admin') ?></span>
            <span class="admin-user-role"><?= Security::e($user['email'] ?? 'admin@penerbit.test') ?></span>
        </div>
        <form action="/admin/logout" method="POST" style="margin:0;">
            <?= \App\Helpers\Security::csrfField() ?>
            <button type="submit" class="btn btn-sm btn-outline-white" title="Keluar dari panel admin">
                Keluar
            </button>
        </form>
    </div>
</aside>
