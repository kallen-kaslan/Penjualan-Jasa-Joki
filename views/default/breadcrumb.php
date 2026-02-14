<?php
/**
 * Breadcrumb Component
 * Reusable breadcrumb navigation
 */

$breadcrumbs = $breadcrumbs ?? [];

if (empty($breadcrumbs)) {
    return;
}
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <?php foreach ($breadcrumbs as $index => $crumb): ?>
            <?php if ($index === array_key_last($breadcrumbs)): ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= clean($crumb['title']) ?>
                </li>
            <?php else: ?>
                <li class="breadcrumb-item">
                    <a href="<?= $crumb['url'] ?>">
                        <?= clean($crumb['title']) ?>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ol>
</nav>