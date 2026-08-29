<?php

declare(strict_types=1);

use App\Helpers\Security;

$isEdit = !empty($book['id']);
$formAction = $isEdit ? '/admin/buku/edit/' . $book['id'] : '/admin/buku';
?>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title"><?= $isEdit ? 'Edit Data Buku' : 'Tambah Buku Baru' ?></h1>
        <p style="color: var(--admin-muted); font-size: 0.875rem;">
            <?= $isEdit ? 'Perbarui informasi naskah, harga, sampul, dan status publikasi.' : 'Lengkapi metadata buku terbitan baru.' ?>
        </p>
    </div>
    <a href="/admin/buku" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar</a>
</div>

<div class="form-card">
    <form action="<?= $formAction ?>" method="POST" enctype="multipart/form-data">
        <?= Security::csrfField() ?>

        <!-- 1. Informasi Utama -->
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 8px;">
            1. Informasi Pokok Buku
        </h3>

        <div class="form-group">
            <label for="bookTitle" class="form-label">Judul Buku *</label>
            <input type="text" id="bookTitle" name="title" class="form-control" value="<?= Security::e($book['title'] ?? '') ?>" required data-slug-source placeholder="Contoh: Metodologi Penelitian Kualitatif">
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="bookSlug" class="form-label">Slug URL (Otomatis)</label>
                <input type="text" id="bookSlug" name="slug" class="form-control" value="<?= Security::e($book['slug'] ?? '') ?>" data-slug-target placeholder="metodologi-penelitian-kualitatif">
            </div>

            <div class="form-group">
                <label for="bookCategory" class="form-label">Kategori *</label>
                <select id="bookCategory" name="category_id" class="form-control" required>
                    <option value="">Pilih Kategori...</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= (($book['category_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                            <?= Security::e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Penulis / Kontributor Buku</label>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; background: #fafafa; padding: 12px; border-radius: var(--radius-sm); border: 1px solid var(--admin-border);">
                <?php foreach ($authors as $author): ?>
                    <label style="display: flex; align-items: center; gap: 8px; font-size: 0.875rem; cursor: pointer;">
                        <input type="checkbox" name="author_ids[]" value="<?= $author['id'] ?>" <?= in_array($author['id'], $selectedAuthorIds ?? []) ? 'checked' : '' ?>>
                        <span><?= Security::e($author['name']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <span style="font-size: 0.75rem; color: var(--admin-muted);">Pilih satu atau lebih penulis. Jika belum terdaftar, tambahkan di menu Penulis.</span>
        </div>

        <div class="form-group">
            <label for="bookSynopsis" class="form-label">Sinopsis & Deskripsi Buku *</label>
            <textarea id="bookSynopsis" name="synopsis" class="form-control" rows="6" required placeholder="Tuliskan ringkasan isi buku, target pembaca, dan keunggulan buku..."><?= Security::e($book['synopsis'] ?? '') ?></textarea>
        </div>

        <!-- 2. Metadata & Detail Penerbitan -->
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-top: 32px; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 8px;">
            2. Metadata & Detail Penerbitan
        </h3>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="bookPrice" class="form-label">Harga Buku (Rp) *</label>
                <input type="number" step="1000" id="bookPrice" name="price" class="form-control" value="<?= Security::e((string)($book['price'] ?? 0)) ?>" required placeholder="75000">
            </div>

            <div class="form-group">
                <label for="bookIsbn" class="form-label">Nomor ISBN / QRCBN</label>
                <input type="text" id="bookIsbn" name="isbn" class="form-control" value="<?= Security::e($book['isbn'] ?? '') ?>" placeholder="978-623-8120-00-0">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="bookPages" class="form-label">Jumlah Halaman</label>
                <input type="number" id="bookPages" name="page_count" class="form-control" value="<?= Security::e((string)($book['page_count'] ?? '')) ?>" placeholder="240">
            </div>

            <div class="form-group">
                <label for="bookYear" class="form-label">Tahun Terbit</label>
                <input type="number" id="bookYear" name="publication_year" class="form-control" value="<?= Security::e((string)($book['publication_year'] ?? date('Y'))) ?>" placeholder="<?= date('Y') ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="bookPublisher" class="form-label">Nama Penerbit</label>
            <input type="text" id="bookPublisher" name="publisher_name" class="form-control" value="<?= Security::e($book['publisher_name'] ?? 'Pustaka Cendekia Nusantara') ?>">
        </div>

        <!-- 3. Sampul & Media -->
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-top: 32px; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 8px;">
            3. Berkas Sampul Buku
        </h3>

        <div class="form-group">
            <label for="coverFile" class="form-label">Unggah Gambar Sampul (Maks. 2 MB, JPEG/PNG/WebP)</label>
            <input type="file" id="coverFile" name="cover" class="form-control" accept="image/jpeg,image/png,image/webp" data-preview="coverPreview">
            
            <div class="image-preview-box">
                <img id="coverPreview" src="<?= !empty($book['cover_path']) ? Security::e($book['cover_path']) : '' ?>" alt="Preview" style="<?= !empty($book['cover_path']) ? 'display:block;' : 'display:none;' ?> width:100%; height:auto;">
            </div>
        </div>

        <!-- 4. Pengaturan & SEO -->
        <h3 style="font-size: 1.125rem; color: var(--admin-primary); margin-top: 32px; margin-bottom: 16px; border-bottom: 1px solid var(--admin-border); padding-bottom: 8px;">
            4. Status Publikasi & SEO
        </h3>

        <div class="form-grid-2">
            <div class="form-group">
                <label for="bookStatus" class="form-label">Status Publikasi *</label>
                <select id="bookStatus" name="status" class="form-control" required>
                    <option value="draft" <?= (($book['status'] ?? 'draft') === 'draft') ? 'selected' : '' ?>>Draft (Belum Tampil di Web)</option>
                    <option value="published" <?= (($book['status'] ?? '') === 'published') ? 'selected' : '' ?>>Published (Tampil di Publik)</option>
                    <option value="archived" <?= (($book['status'] ?? '') === 'archived') ? 'selected' : '' ?>>Archived (Diarsipkan)</option>
                </select>
            </div>

            <div class="form-group" style="display: flex; flex-direction: column; justify-content: center;">
                <label style="display: flex; align-items: center; gap: 8px; font-weight: 600; cursor: pointer; margin-top: 14px;">
                    <input type="checkbox" name="is_featured" value="1" <?= !empty($book['is_featured']) ? 'checked' : '' ?>>
                    <span>Jadikan Buku Pilihan di Beranda</span>
                </label>
            </div>
        </div>

        <div class="form-group">
            <label for="metaTitle" class="form-label">Meta Title SEO (Opsional)</label>
            <input type="text" id="metaTitle" name="meta_title" class="form-control" value="<?= Security::e($book['meta_title'] ?? '') ?>" placeholder="Judul khusus untuk hasil pencarian Google">
        </div>

        <div class="form-group">
            <label for="metaDesc" class="form-label">Meta Description SEO (Opsional)</label>
            <textarea id="metaDesc" name="meta_description" class="form-control" rows="2" placeholder="Deskripsi ringkas untuk snippet mesin pencari..."><?= Security::e($book['meta_description'] ?? '') ?></textarea>
        </div>

        <div style="margin-top: 32px; display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary btn-lg">
                <?= $isEdit ? 'Simpan Perubahan' : 'Simpan & Terbitkan' ?>
            </button>
            <a href="/admin/buku" class="btn btn-outline btn-lg">Batal</a>
        </div>
    </form>
</div>
