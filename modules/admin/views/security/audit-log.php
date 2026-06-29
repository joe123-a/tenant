<?php

use app\widgets\RentFlowGrid;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Audit Log';
?>

<div class="rf-page-head">
    <div>
        <h1>Audit Log</h1>
        <p class="subtitle">System activity and change history.</p>
    </div>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Activity Log</h2>
        <input type="search" class="rf-table-search" placeholder="Search log..." aria-label="Search audit log">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'columns' => [
            ['attribute' => 'user', 'value' => 'user.name', 'label' => 'User'],
            'action',
            'model',
            'model_id',
            'ip_address',
            ['attribute' => 'created_at', 'format' => 'datetime', 'label' => 'When'],
        ],
    ]) ?>
</div>
