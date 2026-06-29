<?php

use yii\helpers\Html;

/**
 * @var array $items Each: ['label' => string, 'url' => array|string|null, 'back' => bool]
 */
?>

<nav class="rf-context-nav mb-3" aria-label="Breadcrumb">
    <?php foreach ($items as $i => $item): ?>
        <?php if ($i > 0): ?><span class="rf-context-sep">/</span><?php endif; ?>
        <?php if (!empty($item['url'])): ?>
            <?php
            $class = !empty($item['back']) ? 'rf-context-back' : 'rf-context-link';
            $label = !empty($item['back']) ? '<i class="typcn typcn-arrow-left-outline"></i> ' . Html::encode($item['label']) : Html::encode($item['label']);
            ?>
            <?= Html::a($label, $item['url'], ['class' => $class]) ?>
        <?php else: ?>
            <span class="rf-context-current"><?= Html::encode($item['label']) ?></span>
        <?php endif; ?>
    <?php endforeach; ?>
</nav>
