<?php

declare(strict_types=1);

namespace App\Services;

use RuntimeException;

class UploadService
{
    private const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Upload an image file securely
     * Returns the relative public path (e.g. /uploads/books/xyz.webp)
     */
    public function uploadImage(array $file, string $subDirectory = 'books'): string
    {
        if (!isset($file['error']) || is_array($file['error'])) {
            throw new RuntimeException('Parameter file upload tidak valid.');
        }

        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                throw new RuntimeException('Tidak ada berkas yang diunggah.');
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                throw new RuntimeException('Ukuran berkas melebihi batas maksimal 2 MB.');
            default:
                throw new RuntimeException('Terjadi kesalahan saat mengunggah berkas.');
        }

        if ($file['size'] > self::MAX_SIZE) {
            throw new RuntimeException('Ukuran berkas terlalu besar. Maksimal 2 MB.');
        }

        // Validate MIME type with finfo
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        if (!array_key_exists($mime, self::ALLOWED_MIMES)) {
            throw new RuntimeException('Format berkas tidak diizinkan. Hanya JPEG, PNG, dan WebP yang diperbolehkan.');
        }

        $extension = self::ALLOWED_MIMES[$mime];
        $filename = sprintf('%s_%s.%s', bin2hex(random_bytes(16)), time(), $extension);

        $uploadRoot = dirname(__DIR__, 2) . '/public/uploads/' . trim($subDirectory, '/');
        if (!is_dir($uploadRoot)) {
            mkdir($uploadRoot, 0755, true);
        }

        $destination = $uploadRoot . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new RuntimeException('Gagal menyimpan berkas ke server.');
        }

        return '/uploads/' . trim($subDirectory, '/') . '/' . $filename;
    }

    /**
     * Delete an uploaded file safely if it is in uploads directory
     */
    public function deleteFile(?string $relativePath): void
    {
        if (empty($relativePath)) {
            return;
        }

        // Only allow deleting within /uploads/
        if (!str_starts_with($relativePath, '/uploads/')) {
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public' . $relativePath;
        if (file_exists($fullPath) && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
