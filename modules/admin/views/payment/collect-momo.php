<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Payment $model */
/** @var app\models\Payment[] $pendingPayments */

$this->title = 'Collect MoMo Payment';
?>

<?php if (!$model->isNewRecord): ?>
<?php
$tenantName = $model->tenant->name ?? 'Tenant';
$initials = strtoupper(substr($tenantName, 0, 1));
$statusMap = ['pending' => 'warning', 'overdue' => 'danger', 'completed' => 'success'];
$statusCls = $statusMap[$model->status] ?? 'neutral';
$unitLabel = $model->lease->unit->unit_number ?? null;
$propertyName = $model->lease->unit->property->name ?? null;
?>

<?= $this->render('@app/views/layouts/partials/rf-context-nav', [
    'items' => [
        ['label' => 'Payments', 'url' => ['index'], 'back' => true],
        ['label' => 'Collect MoMo', 'url' => ['collect-momo'], 'back' => true],
        ['label' => $model->month_for],
    ],
]) ?>

<div class="rf-page-head">
    <div>
        <h1>Collect via Mobile Money</h1>
        <p class="subtitle">Send a payment prompt to <?= Html::encode($tenantName) ?> for <?= Html::encode($model->month_for) ?>.</p>
    </div>
    <span class="rf-status <?= $statusCls ?>"><?= Html::encode(ucfirst($model->status)) ?></span>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="rf-card h-100">
            <div class="rf-card-body rf-profile-card">
                <div class="rf-profile-avatar"><?= Html::encode($initials) ?></div>
                <div class="rf-profile-name"><?= Html::encode($tenantName) ?></div>
                <div class="rf-profile-meta">
                    <i class="typcn typcn-phone"></i> <?= Html::encode($model->tenant->phone ?? '') ?>
                </div>
                <?php if ($propertyName && $unitLabel): ?>
                <div class="rf-profile-meta mt-1">
                    <i class="typcn typcn-home"></i>
                    <?= Html::encode($propertyName) ?> · Unit <?= Html::encode($unitLabel) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="rf-card mt-3">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Payment Details</h2>
                <ul class="rf-info-list">
                    <li><span class="label">Reference</span><span class="value">RF-<?= (int)$model->id ?></span></li>
                    <li><span class="label">Rent Month</span><span class="value"><?= Html::encode($model->month_for) ?></span></li>
                    <li><span class="label">Due Date</span><span class="value"><?= Html::encode($model->due_date) ?></span></li>
                    <li><span class="label">Method</span><span class="value">Mobile Money</span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="rf-card rf-payment-checkout">
            <div class="rf-card-body">
                <div class="rf-payment-hero">
                    <span class="rf-payment-hero-label">Amount to collect</span>
                    <div class="rf-payment-hero-amount">UGX <?= number_format($model->amount) ?></div>
                    <span class="rf-payment-hero-meta">Due by <?= Html::encode($model->due_date) ?></span>
                </div>

                <?php $form = ActiveForm::begin(['options' => ['class' => 'rf-momo-form']]); ?>

                <h2 class="rf-card-title">Select Provider</h2>
                <p class="text-muted small mb-3">The tenant will receive a USSD prompt on their registered number.</p>

                <div class="rf-momo-providers mb-4">
                    <label class="rf-momo-option">
                        <input type="radio" name="method" value="momo_mtn" checked>
                        <span class="rf-momo-option-card">
                            <span class="rf-momo-option-icon mtn">MTN</span>
                            <span class="rf-momo-option-text">
                                <strong>MTN MoMo</strong>
                                <small>077 / 078 numbers</small>
                            </span>
                        </span>
                    </label>
                    <label class="rf-momo-option">
                        <input type="radio" name="method" value="momo_airtel">
                        <span class="rf-momo-option-card">
                            <span class="rf-momo-option-icon airtel">AT</span>
                            <span class="rf-momo-option-text">
                                <strong>Airtel Money</strong>
                                <small>070 / 075 numbers</small>
                            </span>
                        </span>
                    </label>
                </div>

                <div class="rf-payment-note">
                    <i class="typcn typcn-info-large-outline"></i>
                    <span>MoMo collection is simulated in demo mode. Configure MTN/Airtel API keys in production to send live prompts.</span>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <?= Html::submitButton('<i class="typcn typcn-arrow-forward"></i> Send MoMo Request', ['class' => 'btn btn-rf-primary btn-lg', 'encode' => false]) ?>
                    <?= Html::a('Cancel', ['collect-momo'], ['class' => 'btn btn-rf-outline btn-lg']) ?>
                </div>

                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>

<?php else: ?>

<?= $this->render('@app/views/layouts/partials/rf-context-nav', [
    'items' => [
        ['label' => 'Payments', 'url' => ['index'], 'back' => true],
        ['label' => 'Collect MoMo'],
    ],
]) ?>

<div class="rf-page-head">
    <div>
        <h1>Collect MoMo Payment</h1>
        <p class="subtitle">Send a mobile money payment request to the tenant.</p>
    </div>
</div>

<?php
$totalPending = array_sum(array_column($pendingPayments, 'amount'));
?>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Pending', 'value' => count($pendingPayments)],
        ['label' => 'Total Due', 'value' => 'UGX ' . number_format($totalPending), 'class' => 'text-danger'],
    ],
]) ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Select Payment</h2>
            <p class="text-muted small mb-0">Choose a tenant payment to collect via Mobile Money</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search tenants..." aria-label="Search payments">
    </div>
    <?php if (empty($pendingPayments)): ?>
    <div class="rf-card-body">
        <div class="rf-empty-state">
            <i class="typcn typcn-tick-outline"></i>
            <p>No pending payments to collect right now.</p>
            <?= Html::a('View All Payments', ['index'], ['class' => 'btn btn-rf-outline mt-3']) ?>
        </div>
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table rf-table mb-0">
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Phone</th>
                    <th>Month</th>
                    <th>Due</th>
                    <th>Amount</th>
                    <th class="rf-actions-head"></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pendingPayments as $p): ?>
                <?php
                $rowStatus = $p->status === 'overdue' ? 'danger' : 'warning';
                ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= Html::encode($p->tenant->name ?? '') ?></div>
                    </td>
                    <td class="text-muted"><?= Html::encode($p->tenant->phone ?? '') ?></td>
                    <td><?= Html::encode($p->month_for) ?></td>
                    <td><?= Html::encode($p->due_date) ?></td>
                    <td><span class="rf-money">UGX <?= number_format($p->amount) ?></span></td>
                    <td class="rf-actions-cell">
                        <span class="rf-status <?= $rowStatus ?> me-2 d-none d-md-inline"><?= Html::encode(ucfirst($p->status)) ?></span>
                        <?= Html::a('Collect', ['collect-momo', 'id' => $p->id], ['class' => 'btn btn-sm btn-rf-primary']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>
