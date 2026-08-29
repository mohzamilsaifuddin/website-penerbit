<?php

declare(strict_types=1);

use App\Helpers\Security;

if (!empty($flash['success'])): ?>
    <div class="alert alert-success" role="alert">
        <span><?= Security::e($flash['success']) ?></span>
    </div>
<?php endif; ?>

<?php if (!empty($flash['error'])): ?>
    <div class="alert alert-error" role="alert">
        <span><?= Security::e($flash['error']) ?></span>
    </div>
<?php endif; ?>
