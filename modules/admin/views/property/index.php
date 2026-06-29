<?php

use app\widgets\grid\ActionColumn;
use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;

/** @var app\models\PropertySearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\Property $createModel */
/** @var string|null $openModal */

$this->title = 'Properties';
$createModel = $createModel ?? new \app\models\Property();
if (!Yii::$app->user->identity->isSuperAdmin()) {
    $createModel->owner_id = Yii::$app->user->id;
}
?>

<div class="rf-page-head">
    <div>
        <h1>Properties</h1>
        <p class="subtitle">Manage your buildings and rental portfolios.</p>
    </div>
    <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createPropertyModal">
        <i class="typcn typcn-plus"></i> Add Property
    </button>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Property Portfolio</h2>
            <p class="text-muted small mb-0"><?= (int)$dataProvider->totalCount ?> properties</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search properties..." aria-label="Search properties">
    </div>
    <?= RentFlowGrid::widget([
        'summary' => false,
        'dataProvider' => $dataProvider,
        'columns' => [
            [
                'attribute' => 'name',
                'format' => 'raw',
                'value' => fn($model) => Html::a(Html::encode($model->name), ['view', 'id' => $model->id]),
            ],
            'city',
            [
                'attribute' => 'total_units',
                'label' => 'Units',
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'label' => 'Occupied',
                'value' => fn($m) => $m->getOccupiedCount(),
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            [
                'label' => 'Occupancy',
                'format' => 'raw',
                'value' => function ($model) {
                    $rate = $model->getOccupancyRate();
                    $cls = $rate >= 80 ? 'success' : ($rate >= 50 ? 'warning' : 'danger');
                    return '<span class="rf-status ' . $cls . '">' . $rate . '%</span>';
                },
            ],
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-status ' . ($m->status ? 'success' : 'neutral') . '">' . ($m->status ? 'Active' : 'Inactive') . '</span>',
            ],
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {units}',
                'buttons' => [
                    'units' => fn($url, $model) => Html::a('<i class="typcn typcn-th-menu"></i>', ['/admin/unit/index', 'property_id' => $model->id], [
                        'class' => 'rf-action-btn',
                        'title' => 'Units',
                    ]),
                ],
            ],
        ],
    ]) ?>
</div>

<?= $this->render('_modal', ['model' => $createModel]) ?>

<?php if (!empty($openModal)): ?>
<?php $this->registerJs("RentFlow.openModal('{$openModal}');"); ?>
<?php endif; ?>
