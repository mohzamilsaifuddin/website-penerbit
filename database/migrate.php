<?php

declare(strict_types=1);

/**
 * CLI Migration & Database Seeder Script
 * Run with: php database/migrate.php
 */

require_once dirname(__DIR__) . '/config/app.php';

// Autoload
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) require $file;
});

use App\Repositories\Database;

echo "====================================================\n";
echo " Database Migration & Seeder Tool\n";
echo "====================================================\n";

$pdo = Database::getConnection();
$driver = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);

echo "Database Driver: " . strtoupper($driver) . "\n\n";

if ($driver === 'sqlite') {
    echo "Creating SQLite Schema...\n";
    
    // SQLite DDL
    $sqliteDdl = "
    DROP TABLE IF EXISTS audit_logs;
    DROP TABLE IF EXISTS login_attempts;
    DROP TABLE IF EXISTS site_settings;
    DROP TABLE IF EXISTS contact_messages;
    DROP TABLE IF EXISTS publishing_steps;
    DROP TABLE IF EXISTS faqs;
    DROP TABLE IF EXISTS partners;
    DROP TABLE IF EXISTS testimonials;
    DROP TABLE IF EXISTS journals;
    DROP TABLE IF EXISTS publishing_packages;
    DROP TABLE IF EXISTS book_images;
    DROP TABLE IF EXISTS book_authors;
    DROP TABLE IF EXISTS books;
    DROP TABLE IF EXISTS authors;
    DROP TABLE IF EXISTS categories;
    DROP TABLE IF EXISTS users;

    CREATE TABLE users (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      email TEXT UNIQUE NOT NULL,
      password_hash TEXT NOT NULL,
      role TEXT NOT NULL DEFAULT 'admin',
      is_active INTEGER NOT NULL DEFAULT 1,
      last_login_at DATETIME NULL,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL,
      deleted_at DATETIME NULL
    );

    CREATE TABLE categories (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT UNIQUE NOT NULL,
      slug TEXT UNIQUE NOT NULL,
      description TEXT NULL,
      is_active INTEGER NOT NULL DEFAULT 1,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE authors (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      slug TEXT UNIQUE NOT NULL,
      bio TEXT NULL,
      photo_path TEXT NULL,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE books (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      category_id INTEGER NULL,
      title TEXT NOT NULL,
      slug TEXT UNIQUE NOT NULL,
      isbn TEXT UNIQUE NULL,
      publisher_name TEXT NULL DEFAULT 'Pustaka Cendekia Nusantara',
      synopsis TEXT NOT NULL,
      price REAL NOT NULL DEFAULT 0.00,
      page_count INTEGER NULL,
      publication_year INTEGER NULL,
      cover_path TEXT NULL,
      cover_alt TEXT NULL,
      status TEXT NOT NULL DEFAULT 'draft',
      is_featured INTEGER NOT NULL DEFAULT 0,
      sort_order INTEGER NOT NULL DEFAULT 0,
      meta_title TEXT NULL,
      meta_description TEXT NULL,
      published_at DATETIME NULL,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL,
      deleted_at DATETIME NULL,
      FOREIGN KEY (category_id) REFERENCES categories (id)
    );

    CREATE TABLE book_authors (
      book_id INTEGER NOT NULL,
      author_id INTEGER NOT NULL,
      author_order INTEGER NOT NULL DEFAULT 1,
      PRIMARY KEY (book_id, author_id),
      FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE,
      FOREIGN KEY (author_id) REFERENCES authors (id)
    );

    CREATE TABLE book_images (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      book_id INTEGER NOT NULL,
      image_path TEXT NOT NULL,
      alt_text TEXT NULL,
      sort_order INTEGER NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL,
      FOREIGN KEY (book_id) REFERENCES books (id) ON DELETE CASCADE
    );

    CREATE TABLE publishing_packages (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      slug TEXT UNIQUE NOT NULL,
      short_description TEXT NULL,
      price REAL NOT NULL DEFAULT 0.00,
      features_json TEXT NOT NULL,
      badge_text TEXT NULL,
      is_featured INTEGER NOT NULL DEFAULT 0,
      is_active INTEGER NOT NULL DEFAULT 1,
      sort_order INTEGER NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE journals (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      slug TEXT UNIQUE NOT NULL,
      description TEXT NOT NULL,
      e_issn TEXT NULL,
      p_issn TEXT NULL,
      publication_period TEXT NULL,
      scope_text TEXT NULL,
      logo_path TEXT NULL,
      external_url TEXT NULL,
      is_active INTEGER NOT NULL DEFAULT 1,
      sort_order INTEGER NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE testimonials (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      person_name TEXT NOT NULL,
      person_role TEXT NULL,
      quote_text TEXT NOT NULL,
      photo_path TEXT NULL,
      is_active INTEGER NOT NULL DEFAULT 1,
      sort_order INTEGER NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE partners (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      logo_path TEXT NOT NULL,
      website_url TEXT NULL,
      is_active INTEGER NOT NULL DEFAULT 1,
      sort_order INTEGER NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE faqs (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      question TEXT NOT NULL,
      answer TEXT NOT NULL,
      is_active INTEGER NOT NULL DEFAULT 1,
      sort_order INTEGER NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE publishing_steps (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      title TEXT NOT NULL,
      description TEXT NOT NULL,
      icon_key TEXT NULL,
      is_active INTEGER NOT NULL DEFAULT 1,
      sort_order INTEGER NOT NULL DEFAULT 0,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE contact_messages (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      name TEXT NOT NULL,
      email TEXT NULL,
      phone TEXT NULL,
      subject TEXT NOT NULL,
      message TEXT NOT NULL,
      status TEXT NOT NULL DEFAULT 'new',
      ip_hash TEXT NULL,
      created_at DATETIME NOT NULL,
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE site_settings (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      setting_key TEXT UNIQUE NOT NULL,
      setting_value TEXT NULL,
      value_type TEXT NOT NULL DEFAULT 'string',
      updated_at DATETIME NOT NULL
    );

    CREATE TABLE login_attempts (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      identity_hash TEXT NOT NULL,
      attempted_at DATETIME NOT NULL,
      was_successful INTEGER NOT NULL DEFAULT 0
    );

    CREATE TABLE audit_logs (
      id INTEGER PRIMARY KEY AUTOINCREMENT,
      user_id INTEGER NULL,
      action TEXT NOT NULL,
      entity_type TEXT NULL,
      entity_id INTEGER NULL,
      metadata_json TEXT NULL,
      created_at DATETIME NOT NULL,
      FOREIGN KEY (user_id) REFERENCES users (id)
    );
    ";

    $pdo->exec($sqliteDdl);
    echo "✓ Schema tables created successfully!\n";

} else {
    echo "Executing MySQL Schema (schema.sql)...\n";
    $schemaFile = __DIR__ . '/schema.sql';
    $sql = file_get_contents($schemaFile);
    $pdo->exec($sql);
    echo "✓ MySQL Schema applied successfully!\n";
}

echo "\nSeeding Database (seed.sql)...\n";
$seedFile = __DIR__ . '/seed.sql';
$seedSql = file_get_contents($seedFile);

// Split and execute seed statements
$pdo->beginTransaction();
try {
    $pdo->exec($seedSql);
    $pdo->commit();
    echo "✓ Seed data inserted successfully!\n";
} catch (\Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo "✗ Seeding failed: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n====================================================\n";
echo " Database is ready!\n";
echo " Default Admin: admin@penerbit.test / AdminSecret123!\n";
echo "====================================================\n";
