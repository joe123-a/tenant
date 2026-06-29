<?php

use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;
use yii\data\ArrayDataProvider;

/** @var app\models\Payment[] $payments */

$this->title = 'Arrears Report';
$total = array_sum(array_column($payments, 'amount'));
?>

<div class="rf-page-head">
    <div>
        <h1>Arrears Report</h1>
        <p class="subtitle">Overdue rent payments across your portfolio.</p>
    </div>
    <?= Html::a('Record Cash', ['record-cash'], ['class' => 'btn btn-rf-outline']) ?>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Overdue Accounts', 'value' => count($payments), 'class' => 'text-danger'],
        ['label' => 'Total Arrears', 'value' => 'UGX ' . number_format($total), 'class' => 'text-danger'],
    ],
]) ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Overdue Payments</h2>
        <input type="search" class="rf-table-search" placeholder="Search tenants..." aria-label="Search arrears">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => new ArrayDataProvider(['allModels' => $payments, 'pagination' => false]),
        'summary' => false,
        'columns' => [
            ['attribute' => 'tenant', 'value' => 'tenant.name', 'label' => 'Tenant'],
            ['attribute' => 'tenant', 'value' => 'tenant.phone', 'label' => 'Phone'],
            [
                'label' => 'Amount',
                'format' => 'raw',
                'value' => fn($p) => '<span class="rf-money text-danger">UGX ' . number_format($p->amount) . '</span>',
            ],
            'due_date',
            [
                'label' => 'Days Overdue',
                'value' => fn($p) => $p->getDaysOverdue() . ' days',
                'contentOptions' => ['class' => 'text-danger fw-semibold'],
            ],
            [
                'label' => '',
                'format' => 'raw',
                'contentOptions' => ['class' => 'rf-actions-cell'],
                'headerOptions' => ['class' => 'rf-actions-head'],
                'value' => fn($p) => Html::a('Record Cash', ['record-cash', 'id' => $p->id], ['class' => 'btn btn-sm btn-rf-primary']),
            ],
        ],
    ]) ?>
</div>
