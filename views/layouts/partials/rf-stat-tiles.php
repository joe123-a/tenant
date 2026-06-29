<?php

/**
 * @var array $tiles Each: ['label' => string, 'value' => string, 'class' => string optional]
 */
?>

<div class="row g-3 mb-4">
    <?php foreach ($tiles as $tile): ?>
    <div class="col-6 col-md-4 col-xl-<?= $tile['cols'] ?? '2' ?>">
        <div class="rf-stat-tile">
            <span class="rf-stat-tile-label"><?= htmlspecialchars($tile['label']) ?></span>
            <span class="rf-stat-tile-value <?= $tile['class'] ?? '' ?>"><?= $tile['value'] ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>
