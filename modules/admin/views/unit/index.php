<?php

use app\models\Unit;
use app\widgets\grid\ActionColumn;
use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;

/** @var app\models\UnitSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\Property|null $property */
/** @var app\models\Unit $createModel */
/** @var array|null $stats */
/** @var string|null $openModal */

$this->title = $property ? $property->name . ' — Units' : 'All Units';
$createModel = $createModel ?? new Unit();
?>

<?php if ($property): ?>

<nav class="rf-context-nav mb-3">
    <?= Html::a('<i class="typcn typcn-arrow-left-outline"></i> Properties', ['/admin/property/index'], ['class' => 'rf-context-back']) ?>
    <span class="rf-context-sep">/</span>
    <?= Html::a(Html::encode($property->name), ['/admin/property/view', 'id' => $property->id], ['class' => 'rf-context-link']) ?>
    <span class="rf-context-sep">/</span>
    <span class="rf-context-current">Units</span>
</nav>

<div class="rf-property-banner mb-4">
    <div class="rf-property-banner-main">
        <div class="rf-property-banner-icon"><i class="typcn typcn-business-card"></i></div>
        <div>
            <h1 class="rf-property-banner-title"><?= Html::encode($property->name) ?></h1>
            <p class="rf-property-banner-meta mb-0">
                <i class="typcn typcn-location-outline"></i>
                <?= Html::encode($property->address) ?><?= $property->city ? ', ' . Html::encode($property->city) : '' ?>
            </p>
        </div>
    </div>
    <div class="rf-property-banner-actions">
        <?= Html::a('<i class="typcn typcn-pencil"></i> Edit Property', ['/admin/property/update', 'id' => $property->id], ['class' => 'btn btn-rf-outline']) ?>
        <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createUnitModal">
            <i class="typcn typcn-plus"></i> Add Unit
        </button>
    </div>
</div>

<?php if ($stats): ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <div class="rf-stat-tile">
            <span class="rf-stat-tile-label">Total Units</span>
            <span class="rf-stat-tile-value"><?= (int)$stats['total'] ?></span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="rf-stat-tile">
            <span class="rf-stat-tile-label">Occupied</span>
            <span class="rf-stat-tile-value text-success"><?= (int)$stats['occupied'] ?></span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="rf-stat-tile">
            <span class="rf-stat-tile-label">Vacant</span>
            <span class="rf-stat-tile-value" style="color:var(--rf-primary)"><?= (int)$stats['vacant'] ?></span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="rf-stat-tile">
            <span class="rf-stat-tile-label">Maintenance</span>
            <span class="rf-stat-tile-value text-warning"><?= (int)$stats['maintenance'] ?></span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="rf-stat-tile">
            <span class="rf-stat-tile-label">Occupancy</span>
            <span class="rf-stat-tile-value"><?= $stats['occupancy'] ?>%</span>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <div class="rf-stat-tile">
            <span class="rf-stat-tile-label">Monthly Rent</span>
            <span class="rf-stat-tile-value rf-stat-tile-value-sm">UGX <?= number_format($stats['monthly_rent']) ?></span>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Unit List</h2>
            <p class="text-muted small mb-0"><?= (int)$dataProvider->totalCount ?> unit<?= $dataProvider->totalCount !== 1 ? 's' : '' ?> in this property</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search units..." aria-label="Search units">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'columns' => [
            [
                'label' => 'Unit',
                'format' => 'raw',
                'value' => function ($m) {
                    $html = Html::a(Html::encode($m->unit_number), ['view', 'id' => $m->id], ['class' => 'rf-unit-link']);
                    if ($m->description) {
                        $html .= '<div class="text-muted rf-unit-desc">' . Html::encode(mb_strimwidth($m->description, 0, 50, '…')) . '</div>';
                    }
                    return $html;
                },
            ],
            [
                'label' => 'Layout',
                'format' => 'raw',
                'value' => function ($m) {
                    $floor = $m->floor ? 'Floor ' . (int)$m->floor : null;
                    $parts = array_filter([
                        $floor ? '<span class="rf-meta-chip"><i class="typcn typcn-arrow-up-thick"></i> ' . $floor . '</span>' : '',
                        '<span class="rf-meta-chip"><i class="typcn typcn-home-outline"></i> ' . (int)$m->bedrooms . ' bed</span>',
                        '<span class="rf-meta-chip"><i class="typcn typcn-droplet"></i> ' . (int)$m->bathrooms . ' bath</span>',
                    ]);
                    return '<div class="d-flex flex-wrap gap-1">' . implode('', $parts) . '</div>';
                },
            ],
            [
                'attribute' => 'rent_amount',
                'label' => 'Monthly Rent',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-money">UGX ' . number_format($m->rent_amount) . '</span>',
            ],
            [
                'attribute' => 'status',
                'label' => 'Status',
                'format' => 'raw',
                'value' => function ($m) {
                    $map = ['occupied' => 'success', 'vacant' => 'info', 'maintenance' => 'warning'];
                    $cls = $map[$m->status] ?? 'neutral';
                    return '<span class="rf-status ' . $cls . '">' . Html::encode(ucfirst($m->status)) . '</span>';
                },
            ],
            ['class' => ActionColumn::class],
        ],
    ]) ?>
</div>

<?php else: ?>

<div class="rf-page-head">
    <div>
        <h1>All Units</h1>
        <p class="subtitle">Rental units across your entire portfolio.</p>
    </div>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Unit List</h2>
        <input type="search" class="rf-table-search" placeholder="Search units..." aria-label="Search units">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            [
                'attribute' => 'property_id',
                'label' => 'Property',
                'format' => 'raw',
                'value' => fn($m) => Html::a(Html::encode($m->property->name ?? ''), ['/admin/unit/index', 'property_id' => $m->property_id]),
            ],
            [
                'label' => 'Unit',
                'format' => 'raw',
                'value' => fn($m) => Html::a(Html::encode($m->unit_number), ['view', 'id' => $m->id], ['class' => 'rf-unit-link']),
            ],
            [
                'label' => 'Layout',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-meta-chip">' . (int)$m->bedrooms . ' bed</span> <span class="rf-meta-chip">' . (int)$m->bathrooms . ' bath</span>',
            ],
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
            ['class' => ActionColumn::class],
        ],
    ]) ?>
</div>

<?php endif; ?>

<?php if ($property): ?>
    <?= $this->render('_modal', ['model' => $createModel, 'property' => $property]) ?>
    <?php if (!empty($openModal)): ?>
    <?php $this->registerJs("RentFlow.openModal('{$openModal}');"); ?>
    <?php endif; ?>
<?php endif; ?>
