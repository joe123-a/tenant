<?php

use yii\bootstrap5\Html;

/** @var string $title */
/** @var string $description */
/** @var array $features */

$this->title = $title;
?>

<div class="rf-page-head">
    <div>
        <h1><?= Html::encode($title) ?></h1>
        <p class="subtitle"><?= Html::encode($description) ?></p>
    </div>
</div>

<div class="rf-card">
    <div class="rf-card-body">
        <div class="rf-empty-state">
            <i class="typcn typcn-cog-outline"></i>
            <p><span class="rf-status warning">Coming in next release</span></p>

            <?php if (!empty($features)): ?>
            <div class="text-start mx-auto mt-4" style="max-width:420px">
                <h2 class="h6 fw-bold mb-3">Planned features</h2>
                <ul class="text-muted small mb-0">
                    <?php foreach ($features as $feature): ?>
                    <li class="mb-1"><?= Html::encode($feature) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <div class="mt-4">
                <?= Html::a('Back to Dashboard', ['/admin/dashboard/index'], ['class' => 'btn btn-rf-outline']) ?>
            </div>
        </div>
    </div>
</div>
