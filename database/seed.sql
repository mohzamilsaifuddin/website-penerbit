-- ==========================================================
-- Seed Data: Website Penerbit dan Katalog Buku
-- ==========================================================

-- 1. Users (Password: AdminSecret123!)
-- Hash generated using PASSWORD_DEFAULT (bcrypt)
INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Administrator Pustaka', 'admin@penerbit.test', '$2y$12$oPM.CJYuGZrHLa6Vmb/jU.VODsZRetOpqFjvNqB2Z4UTr2p6ZM6Ti', 'admin', 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 2. Categories
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Pendidikan & Referensi', 'pendidikan-dan-referensi', 'Buku ajar, modul kuliah, pedoman riset, dan buku referensi akademik komprehensif.', 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Sains & Teknologi', 'sains-dan-teknologi', 'Karya ilmiah, kecerdasan buatan, teknik informatika, data science, dan ilmu sains terapan.', 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Sosial & Humaniora', 'sosial-dan-humaniora', 'Kajian sosiologi, ilmu komunikasi, psikologi, sejarah, dan dinamika kebudayaan.', 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(4, 'Manajemen & Bisnis', 'manajemen-dan-bisnis', 'Strategi pemasaran digital, kepemimpinan modern, akuntansi, dan kewirausahaan inovatif.', 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(5, 'Agama & Filsafat', 'agama-dan-filsafat', 'Kajian peradaban Islam, etika moral, tasawuf kontemporer, dan filsafat keilmuan.', 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(6, 'Sastra & Fiksi', 'sastra-dan-fiksi', 'Kumpulan cerpen inspiratif, puisi pilihan, dan novel sastra bernilai edukatif.', 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 3. Authors
INSERT INTO `authors` (`id`, `name`, `slug`, `bio`, `photo_path`, `created_at`, `updated_at`) VALUES
(1, 'Prof. Dr. Ir. H. Ahmad Dahlan, M.Eng.', 'prof-dr-ir-h-ahmad-dahlan-m-eng', 'Guru Besar Rekayasa Sistem Cerdas dan Peneliti Senior di bidang Kecerdasan Artifisial dengan puluhan publikasi internasional.', '/assets/img/authors/author-1.webp', '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Dr. Siti Nurhaliza, M.Pd.', 'dr-siti-nurhaliza-m-pd', 'Dosen Senior Pendidikan Karakter dan Konsultan Kurikulum Merdeka di berbagai perguruan tinggi nasional.', '/assets/img/authors/author-2.webp', '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Bambang Triyono, S.E., M.M.', 'bambang-triyono-se-mm', 'Praktisi bisnis digital, konsultan UMKM, dan pembicara seminar transformasi ekonomi kreatif.', '/assets/img/authors/author-3.webp', '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(4, 'Nurul Fadhilah, M.Si.', 'nurul-fadhilah-m-si', 'Peneliti sosiologi terapan dengan fokus kajian media sosial, literasi digital pemuda, dan dinamika komunitas urban.', '/assets/img/authors/author-4.webp', '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(5, 'K.H. Mustofa Kamal, M.Ag.', 'kh-mustofa-kamal-m-ag', 'Cendekiawan muslim, pengasuh pondok pesantren, dan penulis produktif di bidang etika keilmuan dan harmoni sosial.', '/assets/img/authors/author-5.webp', '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 4. Books
INSERT INTO `books` (`id`, `category_id`, `title`, `slug`, `isbn`, `publisher_name`, `synopsis`, `price`, `page_count`, `publication_year`, `cover_path`, `cover_alt`, `status`, `is_featured`, `sort_order`, `meta_title`, `meta_description`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Kecerdasan Artifisial Terapan: Dari Teori ke Implementasi Industri', 'kecerdasan-artifisial-terapan-dari-teori-ke-implementasi-industri', '978-623-8120-01-4', 'Pustaka Cendekia Nusantara', 'Buku ini mengupas tuntas fondasi machine learning, deep learning, serta implementasi nyata generative AI untuk otomatisasi proses bisnis modern. Disusun secara sistematis dengan studi kasus nyata di lingkungan industri nasional, buku ini menjadi referensi utama bagi mahasiswa teknik, dosen, dan praktisi IT.', 98000.00, 320, 2026, '/assets/img/books/book-ai-terapan.webp', 'Sampul Buku Kecerdasan Artifisial Terapan', 'published', 1, 1, 'Buku Kecerdasan Artifisial Terapan - Penerbit Pustaka Cendekia', 'Panduan lengkap machine learning dan implementasi AI industri modern.', '2026-01-10 09:00:00', '2026-01-10 09:00:00', '2026-01-10 09:00:00'),
(2, 1, 'Metodologi Penelitian Kualitatif Komparatif & Etnografi Digital', 'metodologi-penelitian-kualitatif-komparatif-dan-etnografi-digital', '978-623-8120-02-1', 'Pustaka Cendekia Nusantara', 'Panduan metodologis mutakhir untuk akademisi dan mahasiswa pascasarjana dalam merancang penelitian kualitatif berbobot tinggi. Dilengkapi dengan teknik observasi etnografi di ruang digital, analisis wacana kritis, dan pedoman penulisan artikel jurnal terindeks Scopus.', 85000.00, 264, 2025, '/assets/img/books/book-metodologi-penelitian.webp', 'Sampul Buku Metodologi Penelitian Kualitatif Komparatif', 'published', 1, 2, 'Buku Metodologi Penelitian Kualitatif Komparatif & Etnografi Digital', 'Panduan riset kualitatif modern untuk akademisi dan mahasiswa.', '2026-01-12 10:00:00', '2026-01-12 10:00:00', '2026-01-12 10:00:00'),
(3, 4, 'Strategi Manajemen UMKM Berdaya Saing Global', 'strategi-manajemen-umkm-berdaya-saing-global', '978-623-8120-03-8', 'Pustaka Cendekia Nusantara', 'Membongkar strategi praktis scale-up bisnis lokal menembus pasar ekspor dan ekosistem digital. Ditulis oleh praktisi berpengalaman, buku ini memuat panduan tata kelola keuangan, branding autentik, serta manajemen rantai pasok yang efisien.', 79000.00, 210, 2025, '/assets/img/books/book-manajemen-umkm.webp', 'Sampul Buku Strategi Manajemen UMKM Berdaya Saing Global', 'published', 1, 3, 'Strategi Manajemen UMKM Berdaya Saing Global', 'Buku panduan praktis akselerasi bisnis dan scale-up UMKM Indonesia.', '2026-01-15 11:00:00', '2026-01-15 11:00:00', '2026-01-15 11:00:00'),
(4, 3, 'Dinamika Komunikasi Digital dan Perilaku Generasi Alpha', 'dinamika-komunikasi-digital-dan-perilaku-generasi-alpha', '978-623-8120-04-5', 'Pustaka Cendekia Nusantara', 'Eksplorasi sosiologis mendalam mengenai bagaimana algoritma media sosial, kultur streaming, dan interaksi virtual membentuk pola pikir, psikologis, dan relasi sosial generasi termuda di era pasca-modern.', 73000.00, 195, 2026, '/assets/img/books/book-komunikasi-digital.webp', 'Sampul Buku Dinamika Komunikasi Digital Generasi Alpha', 'published', 1, 4, 'Buku Dinamika Komunikasi Digital Generasi Alpha', 'Kajian sosiologi komunikasi terkini tentang perilaku generasi penerus.', '2026-01-18 14:00:00', '2026-01-18 14:00:00', '2026-01-18 14:00:00'),
(5, 5, 'Filsafat Ilmu dan Etika Keilmuan di Era Algoritma', 'filsafat-ilmu-dan-etika-keilmuan-di-era-algoritma', '978-623-8120-05-2', 'Pustaka Cendekia Nusantara', 'Refleksi kritis atas perkembangan teknologi informasi yang melaju pesat. Menelaah bagaimana batas moralitas, integritas akademik, dan hakikat pencarian kebenaran hakiki diuji oleh kehadiran kecerdasan sintetis.', 82000.00, 240, 2025, '/assets/img/books/book-filsafat-ilmu.webp', 'Sampul Buku Filsafat Ilmu dan Etika Keilmuan', 'published', 0, 5, 'Buku Filsafat Ilmu & Etika Keilmuan Era Algoritma', 'Refleksi filosofis atas batas moralitas sains modern dan kecerdasan artifisial.', '2026-01-20 15:00:00', '2026-01-20 15:00:00', '2026-01-20 15:00:00'),
(6, 1, 'Inovasi Model Pembelajaran Berdiferensiasi di Sekolah Menengah', 'inovasi-model-pembelajaran-berdiferensiasi-di-sekolah-menengah', '978-623-8120-06-9', 'Pustaka Cendekia Nusantara', 'Solusi konkret bagi para pendidik dalam mengakomodasi keragaman potensi, minat, dan gaya belajar peserta didik. Dilengkapi rubrik asesmen autentik dan rancangan RPP siap pakai.', 88000.00, 280, 2026, '/assets/img/books/book-pembelajaran-berdiferensiasi.webp', 'Sampul Buku Inovasi Pembelajaran Berdiferensiasi', 'published', 0, 6, 'Buku Model Pembelajaran Berdiferensiasi', 'Pedoman praktis mengajar inklusif dan kreatif bagi para guru profesional.', '2026-01-22 16:00:00', '2026-01-22 16:00:00', '2026-01-22 16:00:00');

-- 5. Book Authors
INSERT INTO `book_authors` (`book_id`, `author_id`, `author_order`) VALUES
(1, 1, 1),
(2, 2, 1),
(2, 4, 2),
(3, 3, 1),
(4, 4, 1),
(5, 5, 1),
(6, 2, 1);

-- 6. Publishing Packages
INSERT INTO `publishing_packages` (`id`, `name`, `slug`, `short_description`, `price`, `features_json`, `badge_text`, `is_featured`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Paket Literasi Reguler', 'paket-literasi-reguler', 'Solusi penerbitan cepat dan ekonomis bagi penulis pemula, komunitas, atau modul internal.', 1450000.00, '["ISBN Resmi Perpustakaan Nasional", "Desain Sampul Standar Premium", "Tata Letak (Layout) Standar", "Editing Ringan (Proofreading Typo)", "5 Eksemplar Buku Cetak Softcover", "Sertifikat Penulis Resmi", "Surat Bukti Terbit (SKPT)"]', NULL, 0, 1, 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Paket Akademik ISBN & HKI', 'paket-akademik-isbn-dan-hki', 'Paket paling diminati para Dosen, Peneliti, dan Widyaiswara untuk kebutuhan KUM/Bkd dan akreditasi.', 2750000.00, '["ISBN Resmi Perpusnas RI & Barcode", "Pendaftaran Hak Cipta (HKI) Kemenkumham", "Tata Letak Layout Buku Standar UNESCO", "Desain Sampul Custom Eksklusif", "Proofreading Mendalam Sesuai EYD V", "10 Eksemplar Buku Cetak Bookpaper", "Publikasi Katalog Nasional & Google Play Book", "Sertifikat Penulis & Surat Keterangan Penerbitan"]', 'Terpopuler', 1, 1, 2, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Paket Kolaborasi Monograf', 'paket-kolaborasi-monograf', 'Didedikasikan untuk konversi hasil riset, tesis, atau disertasi menjadi buku monograf berstandar ilmiah.', 3850000.00, '["ISBN & Barcode Resmi Nasional", "Uji Plagiarisme Turnitin Resmi", "Reviewer Ahli Sesuai Bidang Keilmuan", "Tata Letak Formula Matematika/Tabel Khusus", "Desain Cover Editorial Mewah", "15 Eksemplar Softcover Laminasi Doff/Glossy", "Promosi di Jaringan Perpustakaan Mitra", "E-Book Terindeks DOI Crossref"]', 'Rekomendasi Dosen', 1, 1, 3, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(4, 'Paket Eksklusif Hardcover', 'paket-eksklusif-hardcover', 'Paket prestisius dengan penjilidan Hardcover mewah, pita pembatas, dan distribusi multi-channel nasional.', 5200000.00, '["ISBN & Pendaftaran HKI Terpadu", "Cetak Hardcover Emboss Foil Emas Mewah", "Kertas Isi Premium Bookpaper 72 gsm", "Editing Naskah Menyeluruh & Uji Keaslian", "25 Eksemplar Buku Cetak Hardcover", "Distribusi ke Marketplace Nasional & Toko Buku Mitra", "Landing Page Promosi Khusus Buku", "Liputan Rilis Berita Online"]', 'Eksklusif', 0, 1, 4, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 7. Journals
INSERT INTO `journals` (`id`, `name`, `slug`, `description`, `e_issn`, `p_issn`, `publication_period`, `scope_text`, `logo_path`, `external_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Jurnal Edukasi & Pedagogi Nusantara (JEPN)', 'jurnal-edukasi-dan-pedagogi-nusantara', 'Jurnal ilmiah peer-reviewed yang mempublikasikan riset orisinal di bidang inovasi pendidikan, evaluasi pembelajaran, dan manajemen sekolah.', '2987-112X', '2987-1138', '3 Kali Setahun (April, Agustus, Desember)', 'Inovasi Pembelajaran, Kurikulum, Asesmen Pendidikan, Teknologi Pembelajaran, Kebijakan Edukasi.', '/assets/img/journals/jepn-logo.webp', 'https://ejournal.penerbit-cendekia.test/jepn', 1, 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Indonesian Journal of Applied Informatics & Data Science (IJAIDS)', 'indonesian-journal-of-applied-informatics-and-data-science', 'Wadah publikasi berkala penelitian bidang ilmu komputer terapan, sistem pakar, machine learning, dan tata kelola sistem informasi.', '2995-3421', '2995-343X', '2 Kali Setahun (Juni dan Desember)', 'Machine Learning, Deep Learning, Internet of Things, Cyber Security, Decision Support Systems.', '/assets/img/journals/ijaids-logo.webp', 'https://ejournal.penerbit-cendekia.test/ijaids', 1, 2, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Jurnal Manajemen, Bisnis & Kewirausahaan Kreatif (JMBKK)', 'jurnal-manajemen-bisnis-dan-kewirausahaan-kreatif', 'Fokus pada pengembangan teori dan praktik tata kelola bisnis, ekonomi mikro syariah, manajemen rantai pasok, dan kewirausahaan generasi muda.', '2976-5542', '2976-5550', '2 Kali Setahun (Maret dan September)', 'Strategi Bisnis, Pemasaran Digital, Keuangan Korporasi, Kewirausahaan Sosial, Manajemen SDM.', '/assets/img/journals/jmbkk-logo.webp', 'https://ejournal.penerbit-cendekia.test/jmbkk', 1, 3, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 8. Testimonials
INSERT INTO `testimonials` (`id`, `person_name`, `person_role`, `quote_text`, `photo_path`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Dr. Ir. Hendra Saputra, M.T.', 'Dosen Universitas Airlangga', 'Proses penerbitan buku ajar kami berlangsung sangat profesional. Tim editor tanggap dalam proofreading, pengurusan ISBN tepat waktu, dan kualitas cetakan bukunya sangat memuaskan.', '/assets/img/testimonials/testi-1.webp', 1, 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Dewi Anggraini, S.Pd., M.Hum.', 'Penulis & Guru Berprestasi Nasional', 'Desain cover yang dibuatkan tim sangat memukau dan sesuai karakter tulisan saya. Buku saya sekarang sudah tersebar ke puluhan sekolah dan menjadi referensi penting.', '/assets/img/testimonials/testi-2.webp', 1, 2, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Prof. Dr. H. Muh. Rasyid Ridho, M.Ag.', 'Dekan Fakultas Tarbiyah', 'Penerbit ini sangat konsisten menjaga integritas keilmuan dan legalitas buku. Paket akademiknya sangat membantu dosen dalam meningkatkan angka kredit dan publikasi resmi.', '/assets/img/testimonials/testi-3.webp', 1, 3, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 9. Partners
INSERT INTO `partners` (`id`, `name`, `logo_path`, `website_url`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Perpustakaan Nasional RI', '/assets/img/partners/perpusnas.webp', 'https://www.perpusnas.go.id', 1, 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Ikatan Penerbit Indonesia (IKAPI)', '/assets/img/partners/ikapi.webp', 'https://ikapi.org', 1, 2, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Asosiasi Dosen & Peneliti Nusantara', '/assets/img/partners/adpn.webp', 'https://adpn.or.id', 1, 3, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(4, 'Konsorsium Jurnal Ilmiah Terbuka', '/assets/img/partners/doaj-partner.webp', 'https://doaj.org', 1, 4, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(5, 'Crossref DOI Agency', '/assets/img/partners/crossref.webp', 'https://www.crossref.org', 1, 5, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(6, 'Pusat Dokumentasi dan Informasi Ilmiah', '/assets/img/partners/pdii-brin.webp', NULL, 1, 6, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 10. FAQs
INSERT INTO `faqs` (`id`, `question`, `answer`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Berapa lama estimasi proses penerbitan buku dari naskah masuk hingga cetak?', 'Estimasi waktu penerbitan standar berkisar antara 14 hingga 21 hari kerja, tergantung paket yang dipilih, panjang naskah, serta kecepatan penulis dalam menyetujui proofreading tata letak dan desain sampul.', 1, 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Apakah buku yang diterbitkan mendapatkan ISBN resmi dari Perpusnas RI?', 'Ya, seluruh paket penerbitan kami (Paket Reguler, Akademik, dan Hardcover) didaftarkan secara legal ke Perpustakaan Nasional Republik Indonesia dan dilengkapi barcode resmi pada kover belakang.', 1, 2, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Bagaimana format pengiriman naskah yang direkomendasikan?', 'Naskah dapat dikirimkan dalam format Microsoft Word (.docx) dengan ukuran kertas A4, font Times New Roman / Calibri ukuran 12 pt, spasi 1.5, dan sudah memuat komponen pokok seperti Judul, Sinopsis, Daftar Isi, Biodata Penulis, serta Bab Naskah lengkap.', 1, 3, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(4, 'Apakah hak cipta naskah tetap menjadi milik penulis?', 'Tentu. Hak cipta naskah 100% tetap berada di tangan penulis. Penerbit hanya bertindak sebagai pemegang hak penerbitan dan distribusi sesuai akad kesepakatan bersama.', 1, 4, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(5, 'Apakah saya bisa menerbitkan buku ajar dari hasil tesis atau disertasi?', 'Bisa. Kami menyediakan layanan konversi karya ilmiah/tesis menjadi format buku ajar atau buku monograf yang memenuhi standar penulisan buku referensi nasional dan dapat dinilai angka kreditnya (KUM).', 1, 5, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(6, 'Bagaimana mekanisme pemesanan buku bagi pembaca umum?', 'Pemesanan buku dapat dilakukan secara langsung dengan menekan tombol “Pesan via WhatsApp” pada setiap halaman detail buku di katalog kami. Sistem akan membuat pesan otomatis berisi judul dan detail buku untuk dilayani langsung oleh tim kami.', 1, 6, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 11. Publishing Steps
INSERT INTO `publishing_steps` (`id`, `title`, `description`, `icon_key`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Pengiriman Naskah & Konsultasi', 'Kirimkan draf naskah Anda melalui formulir kirim naskah atau WhatsApp untuk peninjauan awal dan pemilihan paket yang sesuai.', 'file-text', 1, 1, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(2, 'Review & Penyuntingan (Editor)', 'Tim editor kami melakukan proofreading, pemeriksaan tata bahasa, konsistensi ejaan, dan uji kesesuaian format buku.', 'check-circle', 1, 2, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(3, 'Pengurusan Legalitas ISBN', 'Proses pendaftaran ISBN resmi, barcode, dan pencatatan bibliografi di Perpustakaan Nasional Republik Indonesia.', 'award', 1, 3, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(4, 'Tata Letak & Desain Sampul', 'Penataan layout isi buku berstandar internasional dan perancangan desain cover eksklusif yang memikat pembaca.', 'palette', 1, 4, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(5, 'Proses Cetak & Penjilidan', 'Pencetakan dengan mesin digital modern resolusi tinggi, kertas bookpaper premium, dan finishing laminasi berkualitas prima.', 'printer', 1, 5, '2026-01-01 08:00:00', '2026-01-01 08:00:00'),
(6, 'Distribusi & Surat Terbit', 'Pengiriman buku cetak ke alamat penulis, penyerahan bukti deposit wajib Perpusnas, dan penerbitan Surat Keterangan Terbit resmi.', 'truck', 1, 6, '2026-01-01 08:00:00', '2026-01-01 08:00:00');

-- 12. Site Settings
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `value_type`, `updated_at`) VALUES
(1, 'site_name', 'Pustaka Cendekia Nusantara', 'string', '2026-01-01 08:00:00'),
(2, 'tagline', 'Mitra Terpercaya Penerbitan Karya Ilmiah, Buku Ajar & Sastra Indonesia', 'string', '2026-01-01 08:00:00'),
(3, 'logo', '/assets/img/logo.svg', 'image', '2026-01-01 08:00:00'),
(4, 'favicon', '/assets/img/favicon.svg', 'image', '2026-01-01 08:00:00'),
(5, 'email', 'redaksi@pustakacendekia.id', 'string', '2026-01-01 08:00:00'),
(6, 'whatsapp', '6281234567890', 'string', '2026-01-01 08:00:00'),
(7, 'phone', '(021) 7890-1234', 'string', '2026-01-01 08:00:00'),
(8, 'address', 'Jl. Cendekia Akademika No. 45, Gedung Graha Literasi Lt. 3, Jakarta Selatan, DKI Jakarta 12760', 'text', '2026-01-01 08:00:00'),
(9, 'instagram_url', 'https://instagram.com/pustakacendekia', 'string', '2026-01-01 08:00:00'),
(10, 'tiktok_url', 'https://tiktok.com/@pustakacendekia', 'string', '2026-01-01 08:00:00'),
(11, 'hero_title', 'Menerbitkan Karya Berkualitas, Menyebarkan Cahaya Ilmu Pengetahuan', 'string', '2026-01-01 08:00:00'),
(12, 'hero_subtitle', 'Penerbitan buku ajar, monograf riset, jurnal terindeks, dan buku sastra berstandar nasional dengan proses cepat, transparan, dan legalitas resmi ISBN.', 'text', '2026-01-01 08:00:00'),
(13, 'default_meta_title', 'Penerbit Pustaka Cendekia Nusantara | Penerbit Buku Ilmiah & Akademik Resmi', 'string', '2026-01-01 08:00:00'),
(14, 'default_meta_description', 'Layanan penerbitan buku ber-ISBN resmi, jurnal ilmiah, konversi tesis ke buku monograf, dan katalog buku ajar terlengkap di Indonesia.', 'text', '2026-01-01 08:00:00'),
(15, 'about_summary', 'Pustaka Cendekia Nusantara adalah penerbit nasional berbadan hukum yang berkomitmen menjembatani ide para akademisi, peneliti, guru, dan sastrawan ke dalam karya tulis yang inspiratif dan berdaya guna.', 'text', '2026-01-01 08:00:00'),
(16, 'vision_text', 'Menjadi lembaga penerbitan dan pengembang literasi terdepan di Indonesia yang berintegritas, berstandar mutu tinggi, serta adaptif terhadap transformasi digital ilmu pengetahuan.', 'text', '2026-01-01 08:00:00'),
(17, 'mission_text', '1. Menyelenggarakan proses penerbitan profesional, cepat, dan terpercaya bagi seluruh kalangan akademisi dan pegiat literasi.\n2. Mengawal keabsahan legalitas ISBN, HKI, dan deposit karya cetak ke perpustakaan nasional.\n3. Memfasilitasi distribusi karya ilmiah dan referensi berkualitas ke seluruh penjuru nusantara.\n4. Mendorong pertumbuhan budaya membaca dan menulis melalui program kolaboratif.', 'text', '2026-01-01 08:00:00'),
(18, 'legal_info', 'SK Kemenkumham RI: AHU-0012345.AH.01.01.Tahun 2024 | Anggota Luar Biasa IKAPI No: 412/DKI/2024 | NIB: 9120008471921', 'text', '2026-01-01 08:00:00');
