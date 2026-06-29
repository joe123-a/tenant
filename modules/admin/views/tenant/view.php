<?php

use yii\bootstrap5\Html;

/** @var app\models\Tenant $model */

$this->title = $model->name;
$initials = strtoupper(substr($model->name, 0, 1));
$activeLease = null;
foreach ($model->leases as $lease) {
    if ($lease->status === 'active') {
        $activeLease = $lease;
        break;
    }
}
?>

<?= $this->render('@app/views/layouts/partials/rf-context-nav', [
    'items' => [
        ['label' => 'Tenants', 'url' => ['index'], 'back' => true],
        ['label' => $model->name],
    ],
]) ?>

<div class="rf-page-head">
    <div>
        <h1><?= Html::encode($model->name) ?></h1>
        <p class="subtitle">Tenant profile and lease history</p>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="rf-card h-100">
            <div class="rf-card-body rf-profile-card">
                <div class="rf-profile-avatar"><?= $initials ?></div>
                <div class="rf-profile-name"><?= Html::encode($model->name) ?></div>
                <div class="rf-profile-meta">
                    <i class="typcn typcn-phone"></i> <?= Html::encode($model->phone) ?>
                </div>
                <?php if ($activeLease): ?>
                    <span class="rf-status success">Active Lease</span>
                <?php else: ?>
                    <span class="rf-status neutral">No Active Lease</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="rf-card mb-3">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Contact Information</h2>
                <ul class="rf-info-list">
                    <li><span class="label">Phone</span><span class="value"><?= Html::encode($model->phone) ?></span></li>
                    <li><span class="label">Email</span><span class="value"><?= Html::encode($model->user->email ?? '—') ?></span></li>
                    <li><span class="label">National ID</span><span class="value"><?= Html::encode($model->national_id ?: '—') ?></span></li>
                    <li><span class="label">Emergency Contact</span><span class="value"><?= Html::encode($model->emergency_contact_name ?: '—') ?></span></li>
                    <li><span class="label">Emergency Phone</span><span class="value"><?= Html::encode($model->emergency_contact_phone ?: '—') ?></span></li>
                </ul>
            </div>
        </div>
        <div class="rf-card">
            <div class="rf-card-body rf-list-card">
                <h2 class="rf-card-title">Lease History</h2>
                <?php if (empty($model->leases)): ?>
                    <p class="text-muted mb-0">No leases on record.</p>
                <?php else: ?>
                    <?php foreach ($model->leases as $lease): ?>
                        <?php
                        $cls = $lease->status === 'active' ? 'success' : 'neutral';
                        $unit = $lease->unit;
                        $property = $unit->property ?? null;
                        ?>
                        <div class="rf-list-item">
                            <div class="rf-list-item-main">
                                <div class="rf-list-item-title">
                                    <?= Html::encode($property->name ?? 'Property') ?> · Unit <?= Html::encode($unit->unit_number ?? '') ?>
                                </div>
                                <div class="rf-list-item-sub">
                                    <?= Html::encode($lease->start_date) ?> — <?= Html::encode($lease->end_date ?: 'Ongoing') ?>
                                    · UGX <?= number_format($lease->monthly_rent) ?>/mo
                                </div>
                            </div>
                            <span class="rf-status <?= $cls ?>"><?= Html::encode(ucfirst($lease->status)) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
