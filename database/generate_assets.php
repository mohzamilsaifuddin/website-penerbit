<?php

declare(strict_types=1);

/**
 * Generate starter cover & logo WebP images using GD
 */

$books = [
    [
        'file' => 'book-ai-terapan.webp',
        'title' => 'Kecerdasan Artifisial Terapan',
        'subtitle' => 'Dari Teori ke Implementasi Industri',
        'author' => 'Prof. Dr. Ir. H. Ahmad Dahlan, M.Eng.',
        'bg1' => [18, 55, 42],
        'bg2' => [27, 77, 59],
        'accent' => [212, 169, 79]
    ],
    [
        'file' => 'book-metodologi-penelitian.webp',
        'title' => 'Metodologi Penelitian Kualitatif',
        'subtitle' => 'Komparatif & Etnografi Digital',
        'author' => 'Dr. Siti Nurhaliza, M.Pd.',
        'bg1' => [24, 43, 73],
        'bg2' => [36, 64, 107],
        'accent' => [212, 169, 79]
    ],
    [
        'file' => 'book-manajemen-umkm.webp',
        'title' => 'Strategi Manajemen UMKM',
        'subtitle' => 'Berdaya Saing Global di Era Digital',
        'author' => 'Bambang Triyono, S.E., M.M.',
        'bg1' => [74, 35, 90],
        'bg2' => [100, 48, 122],
        'accent' => [220, 180, 90]
    ],
    [
        'file' => 'book-komunikasi-digital.webp',
        'title' => 'Dinamika Komunikasi Digital',
        'subtitle' => 'Dan Perilaku Generasi Alpha',
        'author' => 'Nurul Fadhilah, M.Si.',
        'bg1' => [44, 62, 80],
        'bg2' => [52, 73, 94],
        'accent' => [212, 169, 79]
    ],
    [
        'file' => 'book-filsafat-ilmu.webp',
        'title' => 'Filsafat Ilmu & Etika Keilmuan',
        'subtitle' => 'Di Era Perkembangan Algoritma',
        'author' => 'K.H. Mustofa Kamal, M.Ag.',
        'bg1' => [58, 40, 24],
        'bg2' => [88, 60, 36],
        'accent' => [212, 169, 79]
    ],
    [
        'file' => 'book-pembelajaran-berdiferensiasi.webp',
        'title' => 'Inovasi Pembelajaran Berdiferensiasi',
        'subtitle' => 'Di Sekolah Menengah Indonesia',
        'author' => 'Dr. Siti Nurhaliza, M.Pd.',
        'bg1' => [20, 60, 60],
        'bg2' => [30, 90, 90],
        'accent' => [212, 169, 79]
    ]
];

$booksDir = dirname(__DIR__) . '/public/assets/img/books';
if (!is_dir($booksDir)) {
    mkdir($booksDir, 0755, true);
}

foreach ($books as $b) {
    $w = 400;
    $h = 600;
    $img = imagecreatetruecolor($w, $h);

    // Gradient background
    for ($y = 0; $y < $h; $y++) {
        $ratio = $y / $h;
        $r = (int)($b['bg1'][0] + ($b['bg2'][0] - $b['bg1'][0]) * $ratio);
        $g = (int)($b['bg1'][1] + ($b['bg2'][1] - $b['bg1'][1]) * $ratio);
        $bl = (int)($b['bg1'][2] + ($b['bg2'][2] - $b['bg1'][2]) * $ratio);
        $color = imagecolorallocate($img, $r, $g, $bl);
        imageline($img, 0, $y, $w, $y, $color);
    }

    $gold = imagecolorallocate($img, $b['accent'][0], $b['accent'][1], $b['accent'][2]);
    $white = imagecolorallocate($img, 255, 255, 255);
    $lightGold = imagecolorallocate($img, 245, 230, 190);

    // Frame borders
    imagerectangle($img, 20, 20, $w - 20, $h - 20, $gold);
    imagerectangle($img, 26, 26, $w - 26, $h - 26, $gold);

    // Publisher header text
    imagestring($img, 4, 130, 50, "PUSTAKA CENDEKIA", $gold);
    imageline($img, 100, 75, 300, 75, $gold);

    // Book Title
    imagestring($img, 5, 40, 220, $b['title'], $white);
    imagestring($img, 4, 40, 260, $b['subtitle'], $lightGold);

    // Author
    imageline($img, 40, 480, 360, 480, $gold);
    imagestring($img, 4, 40, 500, "Penulis: " . $b['author'], $white);
    imagestring($img, 2, 40, 540, "ISBN / QRCBN Resmi Perpusnas RI", $lightGold);

    $outPath = $booksDir . '/' . $b['file'];
    imagewebp($img, $outPath, 90);
    imagedestroy($img);
    echo "✓ Generated {$b['file']}\n";
}

echo "All book assets generated.\n";
