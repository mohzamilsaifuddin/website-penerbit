<?php

declare(strict_types=1);

use App\Helpers\Security;

/** @var array $pagination */
$currentPage = (int)($pagination['current_page'] ?? 1);
$lastPage = (int)($pagination['last_page'] ?? 1);

if ($lastPage > 1):
    // Build query params preserving existing filter/search params
    $queryParams = $_GET;
    unset($queryParams['page']);

    $buildUrl = function(int $page) use ($queryParams): string {
        $params = array_merge($queryParams, ['page' => $page]);
        return '?' . http_build_query($params);
    };
?>
<nav class="pagination-wrap" aria-label="Navigasi Halaman Katalog">
    <!-- Prev -->
    <?php if ($currentPage > 1): ?>
        <a href="<?= $buildUrl($currentPage - 1) ?>" class="page-btn" aria-label="Halaman Sebelumnya">&laquo;</a>
    <?php else: ?>
        <span class="page-btn disabled" aria-hidden="true">&laquo;</span>
    <?php endif; ?>

    <!-- Page Numbers -->
    <?php for ($i = 1; $i <= $lastPage; $i++): ?>
        <?php if ($i === $currentPage): ?>
            <span class="page-btn active" aria-current="page"><?= $i ?></span>
        <?php elseif ($i == 1 || $i == $lastPage || ($i >= $currentPage - 2 && $i <= $currentPage + 2)): ?>
            <a href="<?= $buildUrl($i) ?>" class="page-btn"><?= $i ?></a>
        <?php elseif ($i == $currentPage - 3 || $i == $currentPage + 3): ?>
            <span class="page-btn disabled">...</span>
        <?php endif; ?>
    <?php endfor; ?>

    <!-- Next -->
    <?php if ($currentPage < $lastPage): ?>
        <a href="<?= $buildUrl($currentPage + 1) ?>" class="page-btn" aria-label="Halaman Selanjutnya">&raquo;</a>
    <?php else: ?>
        <span class="page-btn disabled" aria-hidden="true">&raquo;</span>
    <?php endif; ?>
</nav>
<?php endif; ?>
