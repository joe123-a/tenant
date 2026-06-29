<?php

use app\widgets\grid\ActionColumn;
use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;

/** @var app\models\TenantSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\TenantForm $createModel */
/** @var array $stats */
/** @var string|null $openModal */

$this->title = 'Tenants';
$createModel = $createModel ?? new \app\models\TenantForm();
?>

<div class="rf-page-head">
    <div>
        <h1>Tenants</h1>
        <p class="subtitle">Register and manage your rental tenants.</p>
    </div>
    <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createTenantModal">
        <i class="typcn typcn-plus"></i> Register Tenant
    </button>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Total Tenants', 'value' => (int)($stats['total'] ?? 0)],
        ['label' => 'Active Leases', 'value' => (int)($stats['active_leases'] ?? 0), 'class' => 'text-success'],
    ],
]) ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Tenant Directory</h2>
            <p class="text-muted small mb-0"><?= (int)$dataProvider->totalCount ?> registered</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search tenants..." aria-label="Search tenants">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'columns' => [
            [
                'label' => 'Tenant',
                'format' => 'raw',
                'value' => function ($model) {
                    $name = $model->user->name ?? '';
                    $initials = strtoupper(substr($name, 0, 1));
                    return '<div class="d-flex align-items-center gap-2">'
                        . '<div class="rf-avatar" style="width:32px;height:32px;font-size:.7rem">' . Html::encode($initials) . '</div>'
                        . '<div>' . Html::a(Html::encode($name), ['view', 'id' => $model->id], ['class' => 'rf-unit-link']) . '</div>'
                        . '</div>';
                },
            ],
            ['attribute' => 'phone', 'value' => 'user.phone', 'label' => 'Phone'],
            ['attribute' => 'national_id', 'label' => 'National ID'],
            [
                'label' => 'Leases',
                'value' => fn($m) => count($m->leases),
                'headerOptions' => ['class' => 'text-center'],
                'contentOptions' => ['class' => 'text-center'],
            ],
            ['class' => ActionColumn::class, 'template' => '{view}'],
        ],
    ]) ?>
</div>

<?= $this->render('_modal', ['model' => $createModel]) ?>

<?php if (!empty($openModal)): ?>
<?php $this->registerJs("RentFlow.openModal('{$openModal}');"); ?>
<?php endif; ?>
