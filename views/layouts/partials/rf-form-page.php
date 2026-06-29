<?php

use yii\bootstrap5\Html;

/**
 * @var string $title
 * @var string|null $subtitle
 * @var array|null $back ['label' => 'Back', 'url' => [...]]
 * @var string $content Form HTML
 */
?>

<?php if (!empty($back)): ?>
<?= $this->render('rf-context-nav', [
    'items' => [
        ['label' => $back['label'] ?? 'Back', 'url' => $back['url'], 'back' => true],
        ['label' => $title],
    ],
]) ?>
<?php endif; ?>

<div class="rf-page-head">
    <div>
        <h1><?= Html::encode($title) ?></h1>
        <?php if (!empty($subtitle)): ?>
            <p class="subtitle"><?= Html::encode($subtitle) ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="rf-card">
    <div class="rf-card-body rf-form-card-body">
        <?= $content ?>
    </div>
</div>
