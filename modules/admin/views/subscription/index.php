<?php

use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Subscriptions';
?>

<div class="rf-page-head">
    <div>
        <h1>Subscriptions</h1>
        <p class="subtitle">Landlord plans and billing status.</p>
    </div>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">All Subscriptions</h2>
            <p class="text-muted small mb-0"><?= (int)$dataProvider->totalCount ?> records</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search..." aria-label="Search subscriptions">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'columns' => [
            ['attribute' => 'landlord', 'value' => 'landlord.name', 'label' => 'Landlord'],
            'plan',
            ['attribute' => 'price_ugx', 'value' => fn($m) => 'UGX ' . number_format($m->price_ugx), 'label' => 'Price'],
            'max_units',
            'start_date',
            'end_date',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-status ' . ($m->status === 'active' ? 'success' : 'neutral') . '">' . Html::encode(ucfirst($m->status)) . '</span>',
            ],
            [
                'label' => '',
                'format' => 'raw',
                'contentOptions' => ['class' => 'rf-actions-cell'],
                'value' => fn($m) => Html::a('Extend', ['extend', 'id' => $m->id], ['class' => 'btn btn-sm btn-rf-outline', 'data-method' => 'post']),
            ],
        ],
    ]) ?>
</div>
