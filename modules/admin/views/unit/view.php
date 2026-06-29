<?php

use yii\bootstrap5\Html;

/** @var app\models\Unit $model */

$this->title = 'Unit ' . $model->unit_number;
$property = $model->property;
$statusMap = ['occupied' => 'success', 'vacant' => 'info', 'maintenance' => 'warning'];
$statusCls = $statusMap[$model->status] ?? 'neutral';
?>

<nav class="rf-context-nav mb-3">
    <?= Html::a('<i class="typcn typcn-arrow-left-outline"></i> Units', ['index', 'property_id' => $model->property_id], ['class' => 'rf-context-back']) ?>
    <span class="rf-context-sep">/</span>
    <span class="rf-context-current">Unit <?= Html::encode($model->unit_number) ?></span>
</nav>

<div class="rf-page-head">
    <div>
        <h1>Unit <?= Html::encode($model->unit_number) ?></h1>
        <p class="subtitle">
            <?= Html::encode($property->name ?? '') ?>
            <?php if ($property?->city): ?> · <?= Html::encode($property->city) ?><?php endif; ?>
        </p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <?= Html::a('<i class="typcn typcn-pencil"></i> Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-rf-primary']) ?>
        <?= Html::a('All Units', ['index', 'property_id' => $model->property_id], ['class' => 'btn btn-rf-outline']) ?>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="rf-card h-100">
            <div class="rf-card-body text-center py-4">
                <div class="rf-unit-avatar mb-3"><?= Html::encode($model->unit_number) ?></div>
                <span class="rf-status <?= $statusCls ?> mb-3"><?= Html::encode(ucfirst($model->status)) ?></span>
                <div class="rf-money-lg">UGX <?= number_format($model->rent_amount) ?></div>
                <div class="text-muted small">per month</div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="rf-card h-100">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Unit Details</h2>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="rf-detail-item">
                            <span class="rf-detail-label">Property</span>
                            <?= Html::a(Html::encode($property->name ?? ''), ['/admin/property/view', 'id' => $property->id ?? 0], ['class' => 'rf-detail-value']) ?>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="rf-detail-item">
                            <span class="rf-detail-label">Floor</span>
                            <span class="rf-detail-value"><?= $model->floor ? (int)$model->floor : 'Ground' ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="rf-detail-item">
                            <span class="rf-detail-label">Bedrooms</span>
                            <span class="rf-detail-value"><?= (int)$model->bedrooms ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="rf-detail-item">
                            <span class="rf-detail-label">Bathrooms</span>
                            <span class="rf-detail-value"><?= (int)$model->bathrooms ?></span>
                        </div>
                    </div>
                    <?php if ($model->description): ?>
                    <div class="col-12">
                        <div class="rf-detail-item">
                            <span class="rf-detail-label">Description</span>
                            <span class="rf-detail-value"><?= nl2br(Html::encode($model->description)) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
