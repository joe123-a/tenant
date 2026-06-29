<?php

use yii\bootstrap5\Html;
use yii\helpers\Url;

/** @var array $stats */
/** @var app\models\Payment[] $recentPayments */
/** @var app\models\MaintenanceRequest[] $recentActivity */
/** @var app\models\Payment[] $overduePayments */

$this->title = 'Dashboard';
$user = Yii::$app->user->identity;
$isSuper = $user->isSuperAdmin();
?>

<div class="rf-page-head">
    <div>
        <h1>Hello, <?= Html::encode($user->name) ?> 👋</h1>
        <p class="subtitle">Here's your RentFlow <?= Html::encode(ucfirst($user->role)) ?> overview.</p>
    </div>
    <select class="rf-filter-select">
        <option>This month</option>
        <option>Last month</option>
        <option>This year</option>
    </select>
</div>

<!-- KPI Row -->
<div class="row g-3 mb-4">
<?php if ($isSuper): ?>
    <?php
    $kpis = [
        ['label' => 'Landlords', 'value' => $stats['total_landlords'] ?? 0, 'trend' => '+12%', 'up' => true],
        ['label' => 'Properties', 'value' => $stats['total_properties'] ?? 0, 'trend' => '+5%', 'up' => true],
        ['label' => 'Total Units', 'value' => $stats['total_units'] ?? 0, 'trend' => '+8%', 'up' => true],
        ['label' => 'Active Leases', 'value' => $stats['active_leases'] ?? 0, 'trend' => '+3%', 'up' => true],
    ];
    ?>
<?php else: ?>
    <?php
    $kpis = [
        ['label' => 'Properties', 'value' => $stats['total_properties'] ?? 0, 'trend' => ($stats['occupancy_rate'] ?? 0) . '% occ.', 'up' => true],
        ['label' => 'Rent Collected', 'value' => 'UGX ' . number_format($stats['rent_collected'] ?? 0), 'trend' => 'This month', 'up' => true],
        ['label' => 'Arrears', 'value' => 'UGX ' . number_format($stats['arrears'] ?? 0), 'trend' => count($overduePayments) . ' overdue', 'up' => false],
        ['label' => 'Open Maintenance', 'value' => $stats['open_maintenance'] ?? 0, 'trend' => ($stats['expiring_leases'] ?? 0) . ' leases expiring', 'up' => false],
    ];
    ?>
<?php endif; ?>

<?php foreach ($kpis as $i => $kpi): ?>
<div class="col-md-6 col-xl-3">
    <div class="rf-card rf-kpi h-100">
        <div class="rf-kpi-label"><?= Html::encode($kpi['label']) ?></div>
        <div class="rf-kpi-value"><?= Html::encode($kpi['value']) ?></div>
        <span class="rf-kpi-trend <?= $kpi['up'] ? 'up' : 'down' ?>"><?= Html::encode($kpi['trend']) ?></span>
        <canvas class="rf-sparkline" id="spark<?= $i ?>" height="40"></canvas>
    </div>
</div>
<?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
    <!-- Chart -->
    <div class="col-lg-8">
        <div class="rf-card h-100">
            <div class="rf-card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="rf-card-title mb-0">Rent Collection Trend</h2>
                    <span class="text-muted small">Last 7 days</span>
                </div>
                <canvas id="rentChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <!-- Activity -->
    <div class="col-lg-4">
        <div class="rf-card h-100">
            <div class="rf-card-body">
                <h2 class="rf-card-title">Latest Updates</h2>
                <div class="rf-tabs">
                    <button class="rf-tab active" type="button">Today</button>
                    <button class="rf-tab" type="button">This week</button>
                </div>
                <?php if (empty($recentActivity) && empty($recentPayments)): ?>
                    <p class="text-muted small mb-0">No recent activity.</p>
                <?php else: ?>
                    <?php foreach (array_slice($recentActivity, 0, 4) as $act): ?>
                    <div class="rf-activity-item">
                        <div class="rf-activity-icon orange"><i class="typcn typcn-wrench"></i></div>
                        <div>
                            <div class="fw-semibold small"><?= Html::encode($act->title) ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?= Html::encode($act->tenant->name ?? '') ?> · <?= Yii::$app->formatter->asRelativeTime($act->created_at) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php foreach (array_slice($recentPayments, 0, 3) as $pay): ?>
                    <div class="rf-activity-item">
                        <div class="rf-activity-icon <?= $pay->status === 'completed' ? 'green' : 'blue' ?>"><i class="typcn typcn-credit-card"></i></div>
                        <div>
                            <div class="fw-semibold small">Payment <?= Html::encode($pay->status) ?></div>
                            <div class="text-muted" style="font-size:.75rem">UGX <?= number_format($pay->amount) ?> · <?= Html::encode($pay->month_for) ?></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Payments table -->
<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Payment Monitoring</h2>
        <div class="d-flex gap-2 flex-wrap">
            <input type="search" class="rf-table-search" placeholder="Search payments...">
            <?php if (!$isSuper): ?>
            <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createPropertyModal">
                <i class="typcn typcn-plus"></i> Property
            </button>
            <?php endif; ?>
            <?= Html::a('View All', ['/admin/payment/index'], ['class' => 'btn btn-rf-outline']) ?>
        </div>
    </div>
    <div class="rf-table-wrap">
        <table class="table table-sm rf-table mb-0">
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Month</th>
                    <th>Amount</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($overduePayments ?: $recentPayments as $p): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rf-avatar" style="width:32px;height:32px;font-size:.7rem"><?= strtoupper(substr($p->tenant->name ?? 'T', 0, 1)) ?></div>
                            <div>
                                <div class="fw-semibold"><?= Html::encode($p->tenant->name ?? '') ?></div>
                                <div class="text-muted" style="font-size:.75rem"><?= Html::encode($p->tenant->phone ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td><?= Html::encode($p->month_for) ?></td>
                    <td class="fw-semibold">UGX <?= number_format($p->amount) ?></td>
                    <td><?= Html::encode($p->due_date) ?></td>
                    <td>
                        <?php
                        $st = $p->status;
                        $cls = $st === 'completed' ? 'success' : ($st === 'overdue' ? 'danger' : 'warning');
                        ?>
                        <span class="rf-status <?= $cls ?>"><?= Html::encode(ucfirst($st)) ?></span>
                    </td>
                    <td>
                        <?php if ($p->status !== 'completed'): ?>
                        <?= Html::a('Record', ['/admin/payment/record-cash', 'id' => $p->id], ['class' => 'btn btn-sm btn-rf-outline']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($overduePayments) && empty($recentPayments)): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No payments yet.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Quick-create property modal on dashboard for landlords
if (!$isSuper):
    $createProperty = new \app\models\Property();
    if (!$user->isSuperAdmin()) {
        $createProperty->owner_id = $user->id;
    }
    echo $this->render('@app/modules/admin/views/property/_modal', ['model' => $createProperty]);
endif;
?>

<?php
$chartData = json_encode([12, 19, 8, 15, 22, 18, 25]);
$this->registerJs(<<<JS
(function(){
    const ctx = document.getElementById('rentChart');
    if (ctx && typeof Chart !== 'undefined') {
        const existing = Chart.getChart(ctx);
        if (existing) existing.destroy();
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],
                datasets: [{
                    label: 'Collected (UGX)',
                    data: {$chartData},
                    backgroundColor: 'rgba(37, 99, 235, 0.7)',
                    borderRadius: 6,
                    barThickness: 28
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f0f0f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
    document.querySelectorAll('.rf-sparkline').forEach(function(el, i) {
        if (typeof Chart === 'undefined') return;
        const existing = Chart.getChart(el);
        if (existing) existing.destroy();
        new Chart(el, {
            type: 'line',
            data: { labels: [1,2,3,4,5], datasets: [{ data: [3,5,4,7,6], borderColor: '#10b981', borderWidth: 2, pointRadius: 0, fill: false, tension: .4 }] },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { x: { display: false }, y: { display: false } } }
        });
    });
})();
JS);
?>
