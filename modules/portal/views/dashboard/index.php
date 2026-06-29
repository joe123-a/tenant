<?php

use yii\bootstrap5\Html;

/** @var app\models\Tenant|null $tenant */
/** @var app\models\Lease|null $lease */
/** @var array $stats */
/** @var app\models\Payment|null $nextPayment */
/** @var app\models\Payment[] $recentPayments */
/** @var app\models\MaintenanceRequest[] $openRequests */

$this->title = 'Dashboard';
$user = Yii::$app->user->identity;
?>

<div class="rf-page-head">
    <div>
        <h1>Hello, <?= Html::encode($user->name) ?> 👋</h1>
        <p class="subtitle">Your RentFlow tenant portal overview.</p>
    </div>
    <?php if ($nextPayment): ?>
        <?= Html::a('<i class="typcn typcn-credit-card"></i> Pay UGX ' . number_format($stats['next_amount']), ['/portal/payment/pay'], ['class' => 'btn btn-rf-primary']) ?>
    <?php endif; ?>
</div>

<?php if (!$lease): ?>
<div class="rf-card">
    <div class="rf-card-body text-center py-5">
        <i class="typcn typcn-home-outline" style="font-size:3.5rem;color:#94a3b8"></i>
        <h5 class="mt-3 fw-bold">No Active Lease</h5>
        <p class="text-muted mb-0">You don't have an active lease yet. Contact your landlord to get access.</p>
    </div>
</div>
<?php else: ?>

<div class="row g-3 mb-4">
    <?php
    $kpis = [
        ['label' => 'Balance Due', 'value' => 'UGX ' . number_format($stats['balance']), 'trend' => $stats['balance'] > 0 ? 'Action needed' : 'All clear', 'up' => $stats['balance'] <= 0],
        ['label' => 'Next Payment', 'value' => $stats['next_due'] ? Yii::$app->formatter->asDate($stats['next_due'], 'php:M j') : '—', 'trend' => $stats['next_amount'] ? 'UGX ' . number_format($stats['next_amount']) : '', 'up' => true],
        ['label' => 'Paid This Year', 'value' => 'UGX ' . number_format($stats['paid_this_year']), 'trend' => 'Year to date', 'up' => true],
        ['label' => 'Open Repairs', 'value' => (int)$stats['open_maintenance'], 'trend' => 'Active requests', 'up' => $stats['open_maintenance'] == 0],
    ];
    foreach ($kpis as $kpi): ?>
    <div class="col-md-6 col-xl-3">
        <div class="rf-card rf-kpi h-100">
            <div class="rf-kpi-label"><?= Html::encode($kpi['label']) ?></div>
            <div class="rf-kpi-value"><?= Html::encode($kpi['value']) ?></div>
            <span class="rf-kpi-trend <?= $kpi['up'] ? 'up' : 'down' ?>"><?= Html::encode($kpi['trend']) ?></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="rf-card h-100">
            <div class="rf-card-body">
                <h2 class="rf-card-title">My Lease</h2>
                <div class="mb-3">
                    <small class="text-muted d-block">Property</small>
                    <strong><?= Html::encode($lease->unit->property->name ?? '') ?></strong>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Unit</small>
                        <strong><?= Html::encode($lease->unit->unit_number ?? '') ?></strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Monthly Rent</small>
                        <strong>UGX <?= number_format($lease->monthly_rent) ?></strong>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Start</small>
                        <?= Html::encode($lease->start_date) ?>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">End</small>
                        <?= Html::encode($lease->end_date ?: 'Ongoing') ?>
                    </div>
                </div>
                <?php if ($stats['lease_days_left'] !== null): ?>
                <div class="progress mb-1" style="height:8px">
                    <div class="progress-bar" style="width:<?= $lease->getProgressPercent() ?>%;background:var(--rf-primary)"></div>
                </div>
                <small class="text-muted"><?= (int)$stats['lease_days_left'] ?> days remaining</small>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="rf-card h-100">
            <div class="rf-table-toolbar">
                <h2 class="rf-card-title mb-0">Recent Payments</h2>
                <?= Html::a('View All', ['/portal/payment/index'], ['class' => 'btn btn-sm btn-rf-outline']) ?>
            </div>
            <div class="rf-table-wrap">
                <table class="table table-sm rf-table mb-0">
                    <thead>
                        <tr><th>Month</th><th>Amount</th><th>Due</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($recentPayments as $p): ?>
                        <tr>
                            <td><?= Html::encode($p->month_for) ?></td>
                            <td class="fw-semibold">UGX <?= number_format($p->amount) ?></td>
                            <td><?= Html::encode($p->due_date) ?></td>
                            <td>
                                <?php $cls = $p->status === 'completed' ? 'success' : ($p->status === 'overdue' ? 'danger' : 'warning'); ?>
                                <span class="rf-status <?= $cls ?>"><?= Html::encode(ucfirst($p->status)) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recentPayments)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">No payments yet.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="rf-card h-100">
            <div class="rf-table-toolbar">
                <h2 class="rf-card-title mb-0">Open Repairs</h2>
                <button type="button" class="btn btn-sm btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createMaintenanceModal">
                    <i class="typcn typcn-plus"></i> New Request
                </button>
            </div>
            <div class="rf-card-body pt-0">
                <?php if (empty($openRequests)): ?>
                    <p class="text-muted mb-0">No open requests. Everything looks good!</p>
                <?php else: ?>
                    <?php foreach ($openRequests as $r): ?>
                    <div class="rf-activity-item">
                        <div class="rf-activity-icon orange"><i class="typcn typcn-wrench"></i></div>
                        <div class="flex-grow-1">
                            <?= Html::a(Html::encode($r->title), ['/portal/maintenance/view', 'id' => $r->id], ['class' => 'fw-semibold text-decoration-none']) ?>
                            <div class="text-muted" style="font-size:.75rem"><?= Html::encode(ucfirst($r->status)) ?> · <?= Html::encode(ucfirst($r->priority)) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="rf-card h-100">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Quick Actions</h2>
                <div class="d-flex flex-wrap gap-2">
                    <?= Html::a('<i class="typcn typcn-credit-card"></i> Pay Rent', ['/portal/payment/pay'], ['class' => 'btn btn-rf-primary']) ?>
                    <button type="button" class="btn btn-rf-outline" data-bs-toggle="modal" data-bs-target="#createMaintenanceModal">
                        <i class="typcn typcn-wrench"></i> Report Issue
                    </button>
                    <?= Html::a('<i class="typcn typcn-chart-bar"></i> History', ['/portal/payment/index'], ['class' => 'btn btn-rf-outline']) ?>
                    <?= Html::a('<i class="typcn typcn-user"></i> Profile', ['/portal/profile/index'], ['class' => 'btn btn-rf-outline']) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$maintenanceModel = new \app\models\MaintenanceRequest();
echo $this->render('../maintenance/_modal', ['model' => $maintenanceModel]);
?>

<?php endif; ?>
