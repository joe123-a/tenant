<?php

use yii\bootstrap5\Html;

/** @var app\models\Lease[] $leases */
/** @var app\models\LeaseForm $createModel */
/** @var app\models\Unit[] $units */
/** @var app\models\Tenant[] $tenants */
/** @var array $stats */
/** @var string|null $openModal */

$this->title = 'Leases';
$createModel = $createModel ?? new \app\models\LeaseForm();
?>

<div class="rf-page-head">
    <div>
        <h1>Leases</h1>
        <p class="subtitle">Active agreements, renewals, and terminations.</p>
    </div>
    <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createLeaseModal">
        <i class="typcn typcn-plus"></i> New Lease
    </button>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Total Leases', 'value' => (int)($stats['total'] ?? 0)],
        ['label' => 'Active', 'value' => (int)($stats['active'] ?? 0), 'class' => 'text-success'],
        ['label' => 'Terminated', 'value' => (int)($stats['terminated'] ?? 0)],
        ['label' => 'Expiring (30d)', 'value' => (int)($stats['expiring'] ?? 0), 'class' => 'text-warning'],
        ['label' => 'Active Rent / mo', 'value' => 'UGX ' . number_format($stats['monthly_rent'] ?? 0), 'class' => 'rf-stat-tile-value-sm', 'cols' => '3'],
    ],
]) ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Lease Agreements</h2>
            <p class="text-muted small mb-0"><?= count($leases) ?> total</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search leases..." aria-label="Search leases">
    </div>
    <div class="rf-datatable">
        <div class="rf-table-wrap">
            <table class="table table-sm rf-table mb-0" role="grid">
                <thead>
                    <tr class="rf-table-head-row">
                        <th>Unit</th>
                        <th>Tenant</th>
                        <th>Monthly Rent</th>
                        <th>Period</th>
                        <th>Status</th>
                        <th class="rf-actions-head"></th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($leases)): ?>
                    <tr><td colspan="6">
                        <div class="rf-table-empty-wrap">
                            <div class="rf-table-empty-inner">
                                <i class="typcn typcn-folder-open"></i>
                                <p>No leases yet. Create your first lease agreement.</p>
                            </div>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($leases as $l): ?>
                    <tr class="rf-table-body-row">
                        <td>
                            <div class="fw-semibold"><?= Html::encode($l->unit->property->name ?? '') ?></div>
                            <div class="text-muted" style="font-size:.75rem">Unit <?= Html::encode($l->unit->unit_number ?? '') ?></div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rf-avatar" style="width:32px;height:32px;font-size:.7rem"><?= strtoupper(substr($l->tenant->name ?? 'T', 0, 1)) ?></div>
                                <?= Html::encode($l->tenant->name ?? '') ?>
                            </div>
                        </td>
                        <td><span class="rf-money">UGX <?= number_format($l->monthly_rent) ?></span></td>
                        <td>
                            <div><?= Html::encode($l->start_date) ?></div>
                            <div class="text-muted" style="font-size:.75rem">to <?= Html::encode($l->end_date ?: 'Ongoing') ?></div>
                        </td>
                        <td>
                            <?php $cls = $l->status === 'active' ? 'success' : 'neutral'; ?>
                            <span class="rf-status <?= $cls ?>"><?= Html::encode(ucfirst($l->status)) ?></span>
                        </td>
                        <td class="rf-actions-cell">
                            <?php if ($l->status === 'active'): ?>
                            <?= Html::beginForm(['terminate', 'id' => $l->id], 'post', ['class' => 'd-inline']) ?>
                            <input type="hidden" name="reason" value="Terminated by landlord">
                            <?= Html::submitButton('Terminate', ['class' => 'btn btn-sm btn-rf-outline text-danger', 'data-confirm' => 'Terminate this lease?']) ?>
                            <?= Html::endForm() ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (!empty($leases)): ?>
        <div class="rf-datatable-footer">
            <div class="rf-datatable-summary">Showing <strong><?= count($leases) ?></strong> lease<?= count($leases) !== 1 ? 's' : '' ?></div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->render('_modal', ['model' => $createModel, 'units' => $units, 'tenants' => $tenants]) ?>

<?php if (!empty($openModal)): ?>
<?php $this->registerJs("RentFlow.openModal('{$openModal}');"); ?>
<?php endif; ?>
