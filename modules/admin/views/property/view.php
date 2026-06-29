<?php

use app\widgets\grid\ActionColumn;
use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;
use yii\data\ArrayDataProvider;

/** @var app\models\Property $model */

$this->title = $model->name;
?>

<?= $this->render('@app/views/layouts/partials/rf-context-nav', [
    'items' => [
        ['label' => 'Properties', 'url' => ['index'], 'back' => true],
        ['label' => $model->name],
    ],
]) ?>

<div class="rf-property-banner mb-4">
    <div class="rf-property-banner-main">
        <div class="rf-property-banner-icon"><i class="typcn typcn-business-card"></i></div>
        <div>
            <h1 class="rf-property-banner-title"><?= Html::encode($model->name) ?></h1>
            <p class="rf-property-banner-meta mb-0">
                <i class="typcn typcn-location-outline"></i>
                <?= Html::encode($model->address) ?>, <?= Html::encode($model->city) ?>
            </p>
        </div>
    </div>
    <div class="rf-property-banner-actions">
        <?= Html::a('<i class="typcn typcn-th-menu"></i> Units', ['/admin/unit/index', 'property_id' => $model->id], ['class' => 'btn btn-rf-outline']) ?>
        <?= Html::a('<i class="typcn typcn-pencil"></i> Edit', ['update', 'id' => $model->id], ['class' => 'btn btn-rf-outline']) ?>
        <?= Html::a('<i class="typcn typcn-plus"></i> Add Unit', ['/admin/unit/create', 'property_id' => $model->id], ['class' => 'btn btn-rf-primary']) ?>
    </div>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Total Units', 'value' => (int)$model->total_units],
        ['label' => 'Occupied', 'value' => $model->getOccupiedCount(), 'class' => 'text-success'],
        ['label' => 'Vacant', 'value' => $model->getVacantCount()],
        ['label' => 'Occupancy', 'value' => $model->getOccupancyRate() . '%'],
    ],
]) ?>

<?php if ($model->description): ?>
<div class="rf-card mb-4">
    <div class="rf-card-body">
        <h2 class="rf-card-title">Description</h2>
        <p class="mb-0 text-muted"><?= nl2br(Html::encode($model->description)) ?></p>
    </div>
</div>
<?php endif; ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Units in this Property</h2>
        <?= Html::a('Manage Units', ['/admin/unit/index', 'property_id' => $model->id], ['class' => 'btn btn-sm btn-rf-outline']) ?>
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => new ArrayDataProvider(['allModels' => $model->units, 'pagination' => false]),
        'summary' => false,
        'columns' => [
            [
                'label' => 'Unit',
                'format' => 'raw',
                'value' => fn($m) => Html::a(Html::encode($m->unit_number), ['/admin/unit/view', 'id' => $m->id], ['class' => 'rf-unit-link']),
            ],
            'floor',
            'bedrooms',
            'bathrooms',
            [
                'attribute' => 'rent_amount',
                'label' => 'Rent',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-money">UGX ' . number_format($m->rent_amount) . '</span>',
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => function ($m) {
                    $map = ['occupied' => 'success', 'vacant' => 'info', 'maintenance' => 'warning'];
                    return '<span class="rf-status ' . ($map[$m->status] ?? 'neutral') . '">' . ucfirst($m->status) . '</span>';
                },
            ],
            ['class' => ActionColumn::class, 'controller' => 'unit', 'template' => '{view} {update}'],
        ],
    ]) ?>
</div>
