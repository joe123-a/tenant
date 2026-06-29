<?php

use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Payment History';
?>

<div class="rf-page-head">
    <div>
        <h1>Payment History</h1>
        <p class="subtitle">Your rent payments and receipts.</p>
    </div>
    <?= Html::a('<i class="typcn typcn-credit-card"></i> Pay Rent', ['pay'], ['class' => 'btn btn-rf-primary']) ?>
</div>

<div class="rf-card rf-card-table">
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            'month_for',
            [
                'label' => 'Amount',
                'value' => fn($p) => 'UGX ' . number_format($p->amount),
                'contentOptions' => ['class' => 'fw-semibold'],
            ],
            'due_date',
            [
                'attribute' => 'payment_date',
                'label' => 'Paid',
                'value' => fn($p) => $p->payment_date ?: '—',
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function ($p) {
                    $cls = $p->status === 'completed' ? 'success' : ($p->status === 'overdue' ? 'danger' : 'warning');
                    return '<span class="rf-status ' . $cls . '">' . Html::encode(ucfirst($p->status)) . '</span>';
                },
            ],
        ],
    ]) ?>
</div>
