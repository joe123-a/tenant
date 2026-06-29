<?php

use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;

/** @var app\models\PaymentSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Payments';
?>

<div class="rf-page-head">
    <div>
        <h1>Payments</h1>
        <p class="subtitle">Track rent collection, arrears, and cash entries.</p>
    </div>
    <?= Html::a('<i class="typcn typcn-plus"></i> Record Cash', ['record-cash'], ['class' => 'btn btn-rf-primary']) ?>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Payment Ledger</h2>
            <p class="text-muted small mb-0"><?= (int)$dataProvider->totalCount ?> records</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search payments..." aria-label="Search payments">
    </div>
    <?= RentFlowGrid::widget([
        'summary' => false,
        'dataProvider' => $dataProvider,
        'columns' => [
            'month_for',
            ['attribute' => 'tenant', 'value' => 'tenant.name', 'label' => 'Tenant'],
            [
                'value' => fn($m) => 'UGX ' . number_format($m->amount),
                'label' => 'Amount',
                'contentOptions' => ['class' => 'fw-semibold'],
            ],
            'due_date',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function ($m) {
                    $cls = $m->status === 'completed' ? 'success' : ($m->status === 'overdue' ? 'danger' : 'warning');
                    return '<span class="rf-status ' . $cls . '">' . Html::encode(ucfirst($m->status)) . '</span>';
                },
            ],
            [
                'label' => 'Actions',
                'format' => 'raw',
                'contentOptions' => ['class' => 'rf-actions-cell'],
                'headerOptions' => ['class' => 'rf-actions-head'],
                'value' => function ($m) {
                    if ($m->status === 'completed') {
                        return '<span class="text-muted small">—</span>';
                    }
                    return Html::a('Cash', ['record-cash', 'id' => $m->id], ['class' => 'btn btn-sm btn-rf-primary me-1'])
                        . Html::a('MoMo', ['collect-momo', 'id' => $m->id], ['class' => 'btn btn-sm btn-rf-outline']);
                },
            ],
        ],
    ]) ?>
</div>
