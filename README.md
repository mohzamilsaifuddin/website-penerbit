# Pustaka Cendekia Nusantara — Website Penerbit & Katalog Buku

Aplikasi web profil penerbit, katalog buku, layanan penerbitan, publikasi jurnal ilmiah, dan panel manajemen admin berbasis **PHP 8.2+ Vanilla MVC**. Dirancang khusus agar sangat ringan, aman, berstandar tinggi, dan **100% kompatibel dengan Shared Hosting cPanel / VPS** tanpa ketergantungan framework berat.

---

## 🌟 Fitur Utama

### 1. Modul Publik
- **Beranda (Home)**: Hero dinamis, 3 poin keunggulan layanan, showcase buku pilihan, paket penerbitan ringkas, 6 langkah prosedur penerbitan naskah, testimoni penulis, daftar mitra/institusi, FAQ accordion interaktif, dan CTA konsultasi WhatsApp.
- **Katalog Buku (Catalog)**:
  - Pencarian multi-field (judul buku, sinopsis, nomor ISBN, nama penulis).
  - Filter kategori dinamis dengan jumlah buku.
  - Sorting (Terbaru, Pilihan, Judul A-Z/Z-A, Harga).
  - Pagination server-side yang mempertahankan query parameter.
  - Empty state ramah pengguna dengan tombol reset filter.
- **Detail Buku (Book Detail)**:
  - Layout 2 kolom (Sampul 35%, Informasi 65%) pada desktop dan 1 kolom responsif pada mobile.
  - Metadata lengkap (Judul, Penulis, Kategori, ISBN/QRCBN, Tahun Terbit, Jumlah Halaman, Harga, Sinopsis, Nama Penerbit).
  - **Integrasi Pemesanan WhatsApp Otomatis**: Tombol *Pesan via WhatsApp* menghasilkan format pesan pre-filled berisi judul buku, ISBN, harga, dan tautan halaman detail.
  - Rekomendasi buku terkait dalam kategori yang sama.
- **Layanan & Paket Penerbitan**: Daftar paket terbit lengkap dengan fasilitas berformat checklist, badge populer, dan tombol konsultasi.
- **Jurnal Ilmiah**: Daftar publikasi berkala ilmiah peer-reviewed dengan E-ISSN, P-ISSN, scope keilmuan, dan tautan portal OJS resmi.
- **Tanya Jawab (FAQ)**: Accordion semantik yang dapat dioperasikan dengan keyboard dan mendukung pembaca layar.
- **Kontak & Pengajuan Naskah**: Informasi alamat kantor, email, WhatsApp, serta formulir pengiriman pesan dengan proteksi anti-spam dan validasi server-side.

### 2. Modul Administrator (`/admin`)
- **Autentikasi & Keamanan**:
  - Login admin dengan pembatasan percobaan login (rate limiting 5 kali gagal per 15 menit).
  - Password hashing standar industri (`PASSWORD_DEFAULT` / Bcrypt).
  - Regenerasi session ID saat login untuk mencegah session fixation.
  - Logout via HTTP POST dengan proteksi CSRF.
- **Dashboard Ringkas**: Metrik statistik total buku, buku terbit, kategori aktif, pesan masuk belum dibaca, daftar buku terbaru, dan log aktivitas audit.
- **CRUD Lengkap**:
  - Kelola Buku (tambah, edit, unggah sampul WebP/JPEG/PNG maks. 2MB, kelola relasi multi-penulis, status draft/published/archived, soft delete).
  - Kelola Kategori Buku (dengan validasi integritas data: kategori tidak dapat dihapus jika masih digunakan oleh buku).
  - Kelola Penulis & Kontributor.
  - Kelola Paket Penerbitan (dengan generator JSON fasilitas).
  - Kelola Jurnal Ilmiah.
  - Kelola Testimoni Penulis.
  - Kelola Logo Mitra & Institusi.
  - Kelola 6 Langkah Alur Prosedur.
  - Kelola Tanya Jawab (FAQ).
  - Kotak Masuk Pesan Kontak (lihat detail pesan, filter status baru/dibaca/arsip, balas via email / WhatsApp).
  - Pengaturan Situs & SEO (ubah nama website, kontak, media sosial, teks hero, alamat, dan meta tags global).

### 3. Keamanan & Kepatuhan Standar
- **CSRF Protection**: Token acak kriptografis di setiap form POST/PUT/DELETE.
- **XSS Prevention**: Output escaping otomatis dengan `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **SQL Injection Prevention**: 100% prepared statements dengan PDO parameter binding.
- **Upload Security**: Validasi MIME type menggunakan `finfo`, pembatasan 2MB, penamaan acak unik, dan pencegahan eksekusi script PHP di direktori `public/uploads/` via `.htaccess`.
- **SEO & Structured Data**: Dynamic Meta Tags, Open Graph, Sitemap XML (`/sitemap.xml`), Robots TXT, Canonical URLs, serta JSON-LD Schema.org (`Organization`, `Book`, `FAQPage`, `BreadcrumbList`).

---

## 📁 Struktur Direktori

```text
website-penerbit/
├── app/
│   ├── Controllers/
│   │   ├── HomeController.php
│   │   ├── ProfileController.php
│   │   ├── BookController.php
│   │   ├── ServiceController.php
│   │   ├── JournalController.php
│   │   ├── FaqController.php
│   │   ├── ContactController.php
│   │   ├── SitemapController.php
│   │   └── Admin/
│   │       ├── AuthController.php
│   │       ├── DashboardController.php
│   │       ├── BookController.php
│   │       ├── CategoryController.php
│   │       ├── AuthorController.php
│   │       ├── PackageController.php
│   │       ├── JournalController.php
│   │       ├── TestimonialController.php
│   │       ├── PartnerController.php
│   │       ├── StepController.php
│   │       ├── FaqController.php
│   │       ├── MessageController.php
│   │       └── SettingController.php
│   ├── Helpers/
│   │   ├── Security.php
│   │   ├── Format.php
│   │   ├── Session.php
│   │   ├── View.php
│   │   └── Seo.php
│   ├── Middleware/
│   │   ├── AuthMiddleware.php
│   │   └── CsrfMiddleware.php
│   ├── Repositories/
│   │   ├── Database.php
│   │   ├── UserRepository.php
│   │   ├── BookRepository.php
│   │   ├── CategoryRepository.php
│   │   ├── AuthorRepository.php
│   │   ├── PackageRepository.php
│   │   ├── JournalRepository.php
│   │   ├── FaqRepository.php
│   │   ├── TestimonialRepository.php
│   │   ├── PartnerRepository.php
│   │   ├── StepRepository.php
│   │   ├── ContactMessageRepository.php
│   │   ├── SiteSettingRepository.php
│   │   ├── LoginAttemptRepository.php
│   │   └── AuditLogRepository.php
│   ├── Services/
│   │   ├── AuthService.php
│   │   ├── BookService.php
│   │   ├── ContactService.php
│   │   ├── SiteSettingService.php
│   │   └── UploadService.php
│   └── Views/
│       ├── layouts/
│       │   ├── main.php
│       │   └── admin.php
│       ├── components/
│       ├── public/
│       └── admin/
├── config/
│   ├── app.php
│   └── database.php
├── database/
│   ├── schema.sql
│   ├── seed.sql
│   ├── migrate.php
│   └── generate_assets.php
├── public/
│   ├── index.php
│   ├── robots.txt
│   ├── .htaccess
│   ├── assets/
│   │   ├── css/
│   │   │   ├── main.css
│   │   │   └── admin.css
│   │   ├── js/
│   │   │   ├── main.js
│   │   │   └── admin.js
│   │   └── img/
│   └── uploads/
│       └── .htaccess
├── storage/
│   └── logs/
├── .env.example
├── .env
├── .htaccess
└── test_features.php
```

---

## 🚀 Panduan Menjalankan Secara Lokal

### Persyaratan Sistem
- PHP 8.2 atau lebih baru
- Ekstensi PHP: `pdo`, `pdo_mysql` (atau `pdo_sqlite`), `fileinfo`, `gd`, `mbstring`

### Langkah Instalasi
1. Masuk ke direktori proyek:
   ```bash
   cd /Users/user/.gemini/antigravity-ide/scratch/website-penerbit
   ```

2. Jalankan migrasi dan seeder database awal:
   ```bash
   php database/migrate.php
   ```

3. Jalankan server lokal:
   ```bash
   php -S 127.0.0.1:8000 public/index.php
   ```

4. Buka di browser:
   - **Halaman Publik**: `http://127.0.0.1:8000`
   - **Panel Admin**: `http://127.0.0.1:8000/admin/login`

### Kredensial Default Administrator
- **Email**: `admin@penerbit.test`
- **Password**: `AdminSecret123!`

---

## 🌐 Panduan Deployment ke Shared Hosting cPanel

1. **Buat Database MySQL di cPanel**:
   - Buka menu *MySQL Databases* di cPanel.
   - Buat database baru (contoh: `u1234_penerbitdb`) dan user database dengan hak akses penuh.

2. **Impor Schema & Data Awal**:
   - Buka *phpMyAdmin*.
   - Pilih database yang baru dibuat, lalu impor berkas `database/schema.sql` diikuti dengan `database/seed.sql`.

3. **Unggah Berkas Proyek**:
   - Ekstrak seluruh berkas proyek ke hosting Anda.
   - Jika document root utama akun cPanel adalah `public_html`, tempatkan isi folder `public/` ke dalam `public_html`, dan letakkan folder `app/`, `config/`, `database/`, `storage/` satu tingkat di luar `public_html` (demi keamanan ekstra).
   - Atau biarkan struktur default dengan berkas `.htaccess` di root yang otomatis merutekan traffic ke `public/`.

4. **Konfigurasi File `.env`**:
   - Buat berkas `.env` di direktori proyek dan sesuaikan kredensial database produksi:
     ```env
     APP_NAME="Pustaka Cendekia Nusantara"
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://namadomainanda.com

     DB_CONNECTION=mysql
     DB_HOST=localhost
     DB_PORT=3306
     DB_DATABASE=u1234_penerbitdb
     DB_USERNAME=u1234_dbuser
     DB_PASSWORD=PasswordKuatDatabaseAnda123!

     SESSION_LIFETIME=7200
     CSRF_SALT=kunci_acak_rahasia_anda_2026
     DEFAULT_WHATSAPP=6281234567890
     ```

5. **Izin Akses Folder (Permissions)**:
   - Pastikan direktori `public/uploads/` dan `storage/` memiliki izin tulis (biasanya `755` pada shared hosting standar).

6. **Ganti Kata Sandi Admin**:
   - Masuk ke `/admin/login` menggunakan kredensial default, lalu perbarui informasi kontak dan data akun admin Anda.

---

## 🧪 Menjalankan Pengujian Otomatis

Untuk memastikan seluruh fungsi business logic, CRUD buku, validasi integritas database, dan helper formatting berjalan sempurna:
```bash
php test_features.php
```
