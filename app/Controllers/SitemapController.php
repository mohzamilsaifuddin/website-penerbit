<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\SiteSettingRepository;

class SitemapController
{
    public function xml(): void
    {
        $bookRepo = new BookRepository();
        $catRepo = new CategoryRepository();
        $settingRepo = new SiteSettingRepository();

        $settings = $settingRepo->getAllAsMap();
        $baseUrl = rtrim($settings['app_url'] ?? 'http://localhost:8000', '/');

        $books = $bookRepo->findPaginated(status: 'published', perPage: 1000)['data'];
        $categories = $catRepo->allActive();

        header('Content-Type: application/xml; charset=utf-8');

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Static routes
        $staticPages = [
            ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => '/profil', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/katalog', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => '/layanan', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/jurnal', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => '/faq', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => '/kontak', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        foreach ($staticPages as $page) {
            echo "  <url>\n";
            echo "    <loc>{$baseUrl}{$page['loc']}</loc>\n";
            echo "    <changefreq>{$page['changefreq']}</changefreq>\n";
            echo "    <priority>{$page['priority']}</priority>\n";
            echo "  </url>\n";
        }

        // Category routes
        foreach ($categories as $cat) {
            echo "  <url>\n";
            echo "    <loc>{$baseUrl}/katalog?kategori={$cat['slug']}</loc>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }

        // Book details
        foreach ($books as $book) {
            $lastMod = !empty($book['updated_at']) ? date('Y-m-d', strtotime($book['updated_at'])) : date('Y-m-d');
            echo "  <url>\n";
            echo "    <loc>{$baseUrl}/buku/{$book['slug']}</loc>\n";
            echo "    <lastmod>{$lastMod}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.9</priority>\n";
            echo "  </url>\n";
        }

        echo '</urlset>';
    }
}
