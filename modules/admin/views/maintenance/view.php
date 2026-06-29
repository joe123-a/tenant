<?php

use yii\bootstrap5\ActiveForm;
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
        <p class="subtitle">Maintenance request details</p>
    </div>
    <div class="d-flex gap-2">
        <span class="rf-priority <?= Html::encode($model->priority) ?>"><?= Html::encode(ucfirst($model->priority)) ?></span>
        <span class="rf-status <?= $statusCls ?>"><?= Html::encode(ucfirst(str_replace('_', ' ', $model->status))) ?></span>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="rf-card mb-3">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Description</h2>
                <p class="mb-0"><?= nl2br(Html::encode($model->description)) ?></p>
            </div>
        </div>
        <div class="rf-card">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Update Status</h2>
                <?php $form = ActiveForm::begin(); ?>
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="open" <?= $model->status === 'open' ? 'selected' : '' ?>>Open</option>
                            <option value="in_progress" <?= $model->status === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                            <option value="resolved" <?= $model->status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                            <option value="closed" <?= $model->status === 'closed' ? 'selected' : '' ?>>Closed</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Note</label>
                        <input name="note" class="form-control" placeholder="Optional note for tenant">
                    </div>
                    <div class="col-md-2">
                        <?= Html::submitButton('Update', ['class' => 'btn btn-rf-primary w-100']) ?>
                    </div>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="rf-card h-100">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Request Info</h2>
                <ul class="rf-info-list">
                    <li><span class="label">Tenant</span><span class="value"><?= Html::encode($model->tenant->name ?? '') ?></span></li>
                    <li><span class="label">Phone</span><span class="value"><?= Html::encode($model->tenant->phone ?? '') ?></span></li>
                    <li><span class="label">Unit</span><span class="value"><?= Html::encode($model->unit->unit_number ?? '') ?></span></li>
                    <li><span class="label">Submitted</span><span class="value"><?= Yii::$app->formatter->asDatetime($model->created_at) ?></span></li>
                </ul>
            </div>
        </div>
    </div>
</div>
