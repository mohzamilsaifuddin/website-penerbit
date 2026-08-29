<?php

declare(strict_types=1);

/**
 * Front Controller & Routing Engine
 */

// Error reporting based on environment
error_reporting(E_ALL);
ini_set('display_errors', '1');

// Static Asset Serving Handler (Guarantees CSS, JS, Images, SVGs, Fonts load perfectly)
$reqUriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$staticPath = __DIR__ . $reqUriPath;

if (is_file($staticPath) && !str_ends_with($staticPath, '.php')) {
    $extension = strtolower(pathinfo($staticPath, PATHINFO_EXTENSION));
    $mimeTypes = [
        'css'   => 'text/css; charset=UTF-8',
        'js'    => 'application/javascript; charset=UTF-8',
        'svg'   => 'image/svg+xml',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'webp'  => 'image/webp',
        'gif'   => 'image/gif',
        'ico'   => 'image/x-icon',
        'woff2' => 'font/woff2',
        'woff'  => 'font/woff',
        'ttf'   => 'font/ttf',
        'json'  => 'application/json',
        'xml'   => 'application/xml',
    ];

    $mime = $mimeTypes[$extension] ?? (mime_content_type($staticPath) ?: 'application/octet-stream');
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($staticPath));
    header('Cache-Control: public, max-age=86400');
    readfile($staticPath);
    exit;
}

// Autoloader for PSR-4 App namespace
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Load Config & Session
require_once dirname(__DIR__) . '/config/app.php';
use App\Helpers\Session;
use App\Helpers\View;
use App\Middleware\AuthMiddleware;
use App\Middleware\CsrfMiddleware;

Session::start();

// Parse Request URI
$requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
if ($requestMethod === 'HEAD') {
    $requestMethod = 'GET';
}

// Normalize URI (remove trailing slash except root)
$path = rtrim($requestUri, '/');
if ($path === '') {
    $path = '/';
}

// Global CSRF Protection for state-changing requests
CsrfMiddleware::handle();

// Share common settings data to all views
$settingRepo = new \App\Repositories\SiteSettingRepository();
View::share('siteSettings', $settingRepo->getAllAsMap());
View::share('baseUrl', rtrim($_ENV['APP_URL'] ?? 'http://localhost:8000', '/'));

// Routing Table
try {
    // -------------------------------------------------------------
    // Public Routes
    // -------------------------------------------------------------
    if ($path === '/' && $requestMethod === 'GET') {
        (new \App\Controllers\HomeController())->index();
        exit;
    }

    if ($path === '/profil' && $requestMethod === 'GET') {
        (new \App\Controllers\ProfileController())->index();
        exit;
    }

    if ($path === '/katalog' && $requestMethod === 'GET') {
        (new \App\Controllers\BookController())->index();
        exit;
    }

    if (preg_match('#^/buku/([a-zA-Z0-9\-_]+)$#', $path, $matches) && $requestMethod === 'GET') {
        (new \App\Controllers\BookController())->show($matches[1]);
        exit;
    }

    if ($path === '/layanan' && $requestMethod === 'GET') {
        (new \App\Controllers\ServiceController())->index();
        exit;
    }

    if ($path === '/jurnal' && $requestMethod === 'GET') {
        (new \App\Controllers\JournalController())->index();
        exit;
    }

    if ($path === '/faq' && $requestMethod === 'GET') {
        (new \App\Controllers\FaqController())->index();
        exit;
    }

    if ($path === '/kontak' && $requestMethod === 'GET') {
        (new \App\Controllers\ContactController())->index();
        exit;
    }

    if ($path === '/kontak' && $requestMethod === 'POST') {
        (new \App\Controllers\ContactController())->submit();
        exit;
    }

    if ($path === '/sitemap.xml' && $requestMethod === 'GET') {
        (new \App\Controllers\SitemapController())->xml();
        exit;
    }

    // -------------------------------------------------------------
    // Admin Auth Routes
    // -------------------------------------------------------------
    if ($path === '/admin/login' && $requestMethod === 'GET') {
        (new \App\Controllers\Admin\AuthController())->login();
        exit;
    }

    if ($path === '/admin/login' && $requestMethod === 'POST') {
        (new \App\Controllers\Admin\AuthController())->processLogin();
        exit;
    }

    if ($path === '/admin/logout' && $requestMethod === 'POST') {
        (new \App\Controllers\Admin\AuthController())->logout();
        exit;
    }

    // -------------------------------------------------------------
    // Admin Protected Routes
    // -------------------------------------------------------------
    if (str_starts_with($path, '/admin')) {
        AuthMiddleware::handle();

        // Dashboard
        if ($path === '/admin' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\DashboardController())->index();
            exit;
        }

        // Books CRUD
        if ($path === '/admin/buku' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\BookController())->index();
            exit;
        }
        if ($path === '/admin/buku/tambah' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\BookController())->create();
            exit;
        }
        if ($path === '/admin/buku' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\BookController())->store();
            exit;
        }
        if (preg_match('#^/admin/buku/edit/(\d+)$#', $path, $matches) && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\BookController())->edit((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/buku/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\BookController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/buku/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\BookController())->delete((int)$matches[1]);
            exit;
        }

        // Categories CRUD
        if ($path === '/admin/kategori' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\CategoryController())->index();
            exit;
        }
        if ($path === '/admin/kategori' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\CategoryController())->store();
            exit;
        }
        if (preg_match('#^/admin/kategori/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\CategoryController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/kategori/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\CategoryController())->delete((int)$matches[1]);
            exit;
        }

        // Authors CRUD
        if ($path === '/admin/penulis' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\AuthorController())->index();
            exit;
        }
        if ($path === '/admin/penulis' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\AuthorController())->store();
            exit;
        }
        if (preg_match('#^/admin/penulis/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\AuthorController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/penulis/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\AuthorController())->delete((int)$matches[1]);
            exit;
        }

        // Packages CRUD
        if ($path === '/admin/paket' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\PackageController())->index();
            exit;
        }
        if ($path === '/admin/paket' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\PackageController())->store();
            exit;
        }
        if (preg_match('#^/admin/paket/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\PackageController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/paket/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\PackageController())->delete((int)$matches[1]);
            exit;
        }

        // Journals CRUD
        if ($path === '/admin/jurnal' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\JournalController())->index();
            exit;
        }
        if ($path === '/admin/jurnal' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\JournalController())->store();
            exit;
        }
        if (preg_match('#^/admin/jurnal/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\JournalController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/jurnal/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\JournalController())->delete((int)$matches[1]);
            exit;
        }

        // Testimonials CRUD
        if ($path === '/admin/testimoni' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\TestimonialController())->index();
            exit;
        }
        if ($path === '/admin/testimoni' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\TestimonialController())->store();
            exit;
        }
        if (preg_match('#^/admin/testimoni/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\TestimonialController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/testimoni/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\TestimonialController())->delete((int)$matches[1]);
            exit;
        }

        // Partners CRUD
        if ($path === '/admin/mitra' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\PartnerController())->index();
            exit;
        }
        if ($path === '/admin/mitra' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\PartnerController())->store();
            exit;
        }
        if (preg_match('#^/admin/mitra/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\PartnerController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/mitra/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\PartnerController())->delete((int)$matches[1]);
            exit;
        }

        // Publishing Steps CRUD
        if ($path === '/admin/prosedur' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\StepController())->index();
            exit;
        }
        if ($path === '/admin/prosedur' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\StepController())->store();
            exit;
        }
        if (preg_match('#^/admin/prosedur/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\StepController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/prosedur/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\StepController())->delete((int)$matches[1]);
            exit;
        }

        // FAQs CRUD
        if ($path === '/admin/faq' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\FaqController())->index();
            exit;
        }
        if ($path === '/admin/faq' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\FaqController())->store();
            exit;
        }
        if (preg_match('#^/admin/faq/edit/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\FaqController())->update((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/faq/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\FaqController())->delete((int)$matches[1]);
            exit;
        }

        // Messages
        if ($path === '/admin/pesan' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\MessageController())->index();
            exit;
        }
        if (preg_match('#^/admin/pesan/(\d+)$#', $path, $matches) && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\MessageController())->show((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/pesan/status/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\MessageController())->updateStatus((int)$matches[1]);
            exit;
        }
        if (preg_match('#^/admin/pesan/hapus/(\d+)$#', $path, $matches) && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\MessageController())->delete((int)$matches[1]);
            exit;
        }

        // Settings
        if ($path === '/admin/pengaturan' && $requestMethod === 'GET') {
            (new \App\Controllers\Admin\SettingController())->index();
            exit;
        }
        if ($path === '/admin/pengaturan' && $requestMethod === 'POST') {
            (new \App\Controllers\Admin\SettingController())->update();
            exit;
        }
    }

    // 404 Fallback
    http_response_code(404);
    echo View::render('public/404', [
        'meta_title' => '404 - Halaman Tidak Ditemukan',
        'currentPage' => '404'
    ]);
} catch (\Throwable $e) {
    http_response_code(500);
    error_log('Application Error: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

    if (!empty($_ENV['APP_DEBUG']) && $_ENV['APP_DEBUG'] === 'true') {
        echo '<div style="font-family:sans-serif;padding:30px;background:#fff1f1;color:#b42318;">';
        echo '<h2>Terjadi Kesalahan Server (Debug Mode)</h2>';
        echo '<p><strong>Pesan:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
        echo '<pre style="background:#fff;padding:15px;border:1px solid #fecdd3;overflow:auto;">' . htmlspecialchars($e->getTraceAsString()) . '</pre>';
        echo '</div>';
    } else {
        echo View::render('public/500', [
            'meta_title' => '500 - Terjadi Kesalahan Sistem',
            'currentPage' => '500'
        ]);
    }
}
