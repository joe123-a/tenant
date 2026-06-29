<?php

use app\widgets\grid\ActionColumn;
use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;

/** @var app\models\MaintenanceSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Maintenance Requests';
?>

<div class="rf-page-head">
    <div>
        <h1>Maintenance</h1>
        <p class="subtitle">Repair requests from tenants across your properties.</p>
    </div>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Open Requests</h2>
            <p class="text-muted small mb-0"><?= (int)$dataProvider->totalCount ?> requests</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search requests..." aria-label="Search maintenance">
    </div>
    <?= RentFlowGrid::widget([
        'summary' => false,
        'dataProvider' => $dataProvider,
        'columns' => [
            [
                'attribute' => 'id',
                'headerOptions' => ['style' => 'width:70px'],
                'contentOptions' => ['class' => 'text-muted'],
            ],
            [
                'attribute' => 'title',
                'format' => 'raw',
                'value' => fn($m) => Html::a(Html::encode($m->title), ['view', 'id' => $m->id]),
            ],
            ['attribute' => 'tenant', 'value' => 'tenant.name', 'label' => 'Tenant'],
            ['attribute' => 'unit', 'value' => 'unit.unit_number', 'label' => 'Unit'],
            [
                'attribute' => 'priority',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-priority ' . Html::encode($m->priority) . '">' . Html::encode(ucfirst($m->priority)) . '</span>',
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function ($m) {
                    $map = ['open' => 'warning', 'in_progress' => 'info', 'resolved' => 'success', 'closed' => 'neutral'];
                    $cls = $map[$m->status] ?? 'neutral';
                    return '<span class="rf-status ' . $cls . '">' . Html::encode(ucfirst(str_replace('_', ' ', $m->status))) . '</span>';
                },
            ],
            ['class' => ActionColumn::class, 'template' => '{view}'],
        ],
    ]) ?>
</div>
