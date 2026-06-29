<?php

use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;
use yii\data\ArrayDataProvider;

/** @var app\models\Lease[] $leases */
/** @var int $days */

$this->title = 'Lease Expiry';
?>

<div class="rf-page-head">
    <div>
        <h1>Lease Expiry</h1>
        <p class="subtitle">Active leases ending within the selected window.</p>
    </div>
    <form method="get" class="d-flex gap-2 align-items-center">
        <select name="days" class="form-select form-select-sm" style="width:auto">
            <?php foreach ([30, 60, 90] as $d): ?>
            <option value="<?= $d ?>" <?= (int)$days === $d ? 'selected' : '' ?>><?= $d ?> days</option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-sm btn-rf-outline">Apply</button>
    </form>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Expiring Leases', 'value' => count($leases), 'class' => count($leases) ? 'text-warning' : ''],
        ['label' => 'Window', 'value' => (int)$days . ' days'],
    ],
]) ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Upcoming Expirations</h2>
        <input type="search" class="rf-table-search" placeholder="Search..." aria-label="Search leases">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => new ArrayDataProvider(['allModels' => $leases, 'pagination' => false]),
        'summary' => false,
        'columns' => [
            ['attribute' => 'unit', 'value' => 'unit.unit_number', 'label' => 'Unit'],
            ['attribute' => 'tenant', 'value' => 'tenant.name', 'label' => 'Tenant'],
            'end_date',
            [
                'label' => 'Days Left',
                'format' => 'raw',
                'value' => function ($l) {
                    $days = $l->getDaysRemaining();
                    $cls = $days <= 14 ? 'danger' : 'warning';
                    return '<span class="rf-status ' . $cls . '">' . $days . ' days</span>';
                },
            ],
        ],
    ]) ?>
</div>
