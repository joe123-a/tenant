<?php

use app\widgets\RentFlowGrid;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'SMS Log';
?>

<div class="rf-page-head">
    <div>
        <h1>SMS Log</h1>
        <p class="subtitle">Outbound messages and delivery status.</p>
    </div>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Message History</h2>
        <input type="search" class="rf-table-search" placeholder="Search SMS..." aria-label="Search SMS log">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'columns' => [
            'phone',
            'message',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-status ' . ($m->status === 'sent' ? 'success' : 'warning') . '">' . htmlspecialchars($m->status) . '</span>',
            ],
            'provider',
            ['attribute' => 'created_at', 'format' => 'datetime', 'label' => 'Sent'],
        ],
    ]) ?>
</div>
