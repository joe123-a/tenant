<?php

use yii\bootstrap5\Html;

/** @var app\models\MaintenanceRequest $model */

$this->title = 'Request #' . $model->id;
$statusMap = ['open' => 'warning', 'in_progress' => 'info', 'resolved' => 'success', 'closed' => 'neutral'];
$statusCls = $statusMap[$model->status] ?? 'neutral';
?>

<?= $this->render('@app/views/layouts/partials/rf-context-nav', [
    'items' => [
        ['label' => 'Maintenance', 'url' => ['index'], 'back' => true],
        ['label' => '#' . $model->id],
    ],
]) ?>

<div class="rf-page-head">
    <div>
        <h1><?= Html::encode($model->title) ?></h1>
        <p class="subtitle">Your repair request</p>
    </div>
    <div class="d-flex gap-2">
        <span class="rf-priority <?= Html::encode($model->priority) ?>"><?= Html::encode(ucfirst($model->priority)) ?></span>
        <span class="rf-status <?= $statusCls ?>"><?= Html::encode(ucfirst(str_replace('_', ' ', $model->status))) ?></span>
    </div>
</div>

<div class="rf-card">
    <div class="rf-card-body">
        <h2 class="rf-card-title">Description</h2>
        <p class="mb-4"><?= nl2br(Html::encode($model->description)) ?></p>
        <ul class="rf-info-list">
            <li><span class="label">Submitted</span><span class="value"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></span></li>
            <?php if ($model->unit): ?>
            <li><span class="label">Unit</span><span class="value"><?= Html::encode($model->unit->unit_number) ?></span></li>
            <?php endif; ?>
        </ul>
    </div>
</div>
