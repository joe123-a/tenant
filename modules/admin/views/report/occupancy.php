<?php

use yii\bootstrap5\Html;

/** @var array $data */

$this->title = 'Occupancy Report';
$avgRate = count($data) ? round(array_sum(array_column($data, 'rate')) / count($data), 1) : 0;
$totalOccupied = array_sum(array_column($data, 'occupied'));
$totalVacant = array_sum(array_column($data, 'vacant'));
?>

<div class="rf-page-head">
    <div>
        <h1>Occupancy Report</h1>
        <p class="subtitle">Vacancy and occupancy rates by property.</p>
    </div>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Properties', 'value' => count($data)],
        ['label' => 'Occupied Units', 'value' => $totalOccupied, 'class' => 'text-success'],
        ['label' => 'Vacant Units', 'value' => $totalVacant],
        ['label' => 'Avg Occupancy', 'value' => $avgRate . '%'],
    ],
]) ?>

<?php if (empty($data)): ?>
<div class="rf-card">
    <div class="rf-card-body text-center text-muted py-5">No properties to report on yet.</div>
</div>
<?php else: ?>
    <?php foreach ($data as $row): ?>
    <div class="rf-card rf-occupancy-card mb-3">
        <div class="rf-card-body">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                <div>
                    <h2 class="rf-card-title mb-1"><?= Html::encode($row['property']->name) ?></h2>
                    <p class="text-muted small mb-0"><?= Html::encode($row['property']->city) ?></p>
                </div>
                <span class="rf-status <?= $row['rate'] >= 80 ? 'success' : ($row['rate'] >= 50 ? 'warning' : 'danger') ?>">
                    <?= $row['rate'] ?>%
                </span>
            </div>
            <div class="rf-progress-track mb-2">
                <div class="rf-progress-fill" style="width:<?= min(100, (float)$row['rate']) ?>%"></div>
            </div>
            <div class="d-flex gap-3 small text-muted">
                <span><strong class="text-success"><?= (int)$row['occupied'] ?></strong> occupied</span>
                <span><strong><?= (int)$row['vacant'] ?></strong> vacant</span>
                <span><strong><?= (int)$row['total'] ?></strong> total units</span>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
