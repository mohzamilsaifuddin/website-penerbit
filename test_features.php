<?php

declare(strict_types=1);

/**
 * Automated Verification Script for Website Penerbit
 */

require_once 'config/app.php';
require_once 'app/Repositories/Database.php';

spl_autoload_register(function ($c) {
    $f = 'app/' . str_replace(['App\\', '\\'], ['', '/'], $c) . '.php';
    if (file_exists($f)) require $f;
});

use App\Helpers\Format;
use App\Helpers\Security;
use App\Helpers\Seo;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ContactMessageRepository;
use App\Repositories\PackageRepository;
use App\Repositories\SiteSettingRepository;
use App\Services\AuthService;
use App\Services\BookService;
use App\Services\ContactService;

echo "========================================================\n";
echo " Starting Automated Tests for Website Penerbit\n";
echo "========================================================\n\n";

$passCount = 0;
$failCount = 0;

function assertTest(string $name, bool $condition): void {
    global $passCount, $failCount;
    if ($condition) {
        echo "  ✓ PASS: {$name}\n";
        $passCount++;
    } else {
        echo "  ✗ FAIL: {$name}\n";
        $failCount++;
    }
}

// 1. Formatting & Helpers Test
echo "1. Testing Format and Security Helpers...\n";
assertTest("Rupiah formatting", Format::rupiah(73000) === 'Rp73.000');
assertTest("Rupiah formatting large", Format::rupiah(1450000) === 'Rp1.450.000');
assertTest("WhatsApp number cleanup 0812...", Format::whatsappNumber('081234567890') === '6281234567890');
assertTest("Slugify Indonesian text", Format::slugify('Buku & Riset: Etnografi Digital 2026!') === 'buku-riset-etnografi-digital-2026');
assertTest("HTML Escaping", Security::e('<script>alert("xss")</script>') === '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;');

// 2. Authentication Test
echo "\n2. Testing Authentication Service...\n";
$auth = new AuthService();
try {
    $user = $auth->login('admin@penerbit.test', 'AdminSecret123!', '127.0.0.1');
    assertTest("Admin login successful", !empty($user['id']) && $user['role'] === 'admin');
    assertTest("Auth check is true", $auth->check() === true);
    $auth->logout();
    assertTest("Auth logout successful", $auth->check() === false);
} catch (\Throwable $e) {
    assertTest("Admin login exception: " . $e->getMessage(), false);
}

// 3. Contact Form Submission
echo "\n3. Testing Contact Message Service...\n";
$contactService = new ContactService();
$msgId = $contactService->sendMessage([
    'name' => 'Dr. Bambang Hermanto',
    'email' => 'bambang.hermanto@univ.ac.id',
    'phone' => '081299887766',
    'subject' => 'Konsultasi Buku Monograf Hukum',
    'message' => 'Saya ingin konsultasi mengenai penerbitan naskah monograf riset hukum tata negara.'
], '127.0.0.1');

$msgRepo = new ContactMessageRepository();
$savedMsg = $msgRepo->findById($msgId);
assertTest("Contact message saved in database", !empty($savedMsg) && $savedMsg['status'] === 'new');

// 4. Book Service & CRUD Test
echo "\n4. Testing Book CRUD & Unique Slug...\n";
$bookService = new BookService();
$bookRepo = new BookRepository();
$randomIsbn = '978-623-' . rand(1000, 9999) . '-' . rand(10, 99) . '-' . rand(0, 9);
$newBookId = $bookService->createBook([
    'title' => 'Panduan Transformasi Digital Perguruan Tinggi ' . time(),
    'synopsis' => 'Buku pedoman komprehensif implementasi teknologi cloud dan AI pada tata kelola kampus modern.',
    'price' => 89000,
    'isbn' => $randomIsbn,
    'category_id' => 2,
    'status' => 'published',
    'is_featured' => 1,
    'page_count' => 210,
    'publication_year' => 2026,
    'publisher_name' => 'Pustaka Cendekia Nusantara'
], [1], null, 1);

$createdBook = $bookRepo->findById($newBookId);
assertTest("Book created with generated slug", str_starts_with($createdBook['slug'], 'panduan-transformasi-digital-perguruan-tinggi'));
assertTest("Book has author relation attached", count($createdBook['authors']) === 1);

// Test Duplicate Slug Auto-Resolution
$duplicateSlugBookId = $bookService->createBook([
    'title' => 'Panduan Transformasi Digital Perguruan Tinggi ' . time(),
    'synopsis' => 'Edisi revisi untuk politeknik dan vokasi.',
    'price' => 85000,
    'category_id' => 2,
    'status' => 'draft',
], [1], null, 1);

$duplicateBook = $bookRepo->findById($duplicateSlugBookId);
assertTest("Duplicate title gets unique slug suffix", str_contains($duplicateBook['slug'], '-1'));

// Soft delete
$bookService->deleteBook($duplicateSlugBookId, 1);
$deletedLookup = $bookRepo->findById($duplicateSlugBookId);
assertTest("Soft deleted book is not returned by active queries", $deletedLookup === null);

// 5. Category Constraints Test (Cannot delete category with books)
echo "\n5. Testing Database Business Constraints...\n";
$catRepo = new CategoryRepository();
$isUsed = $catRepo->isUsedByBooks(1);
assertTest("Category with active books is flagged as used", $isUsed === true);

// 6. WhatsApp Message Link Generation
echo "\n6. Testing WhatsApp Integration Link...\n";
$waUrl = Format::whatsappUrl('6281234567890', "Halo Redaksi, saya pesan buku: Kecerdasan Artifisial");
assertTest("WhatsApp wa.me link contains correct URL structure", str_starts_with($waUrl, 'https://wa.me/6281234567890?text='));

// 7. Structured Data JSON-LD Output
echo "\n7. Testing Structured Data SEO Generation...\n";
$bookSchema = Seo::bookSchema($createdBook, 'http://localhost:8000');
assertTest("Book schema output has JSON-LD script", str_starts_with($bookSchema, '<script type="application/ld+json">'));
assertTest("Book schema contains title", str_contains($bookSchema, 'Panduan Transformasi Digital Perguruan Tinggi'));

echo "\n========================================================\n";
echo " Test Results: {$passCount} Passed, {$failCount} Failed\n";
echo "========================================================\n";

if ($failCount > 0) {
    exit(1);
}
