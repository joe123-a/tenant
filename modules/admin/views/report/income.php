<?php

use app\widgets\RentFlowGrid;
use yii\bootstrap5\Html;
use yii\data\ArrayDataProvider;

/** @var string $month */
/** @var float $billed */
/** @var float $collected */
/** @var float $arrears */
/** @var float $rate */
/** @var app\models\Payment[] $payments */

$this->title = 'Income Statement';
?>

<div class="rf-page-head">
    <div>
        <h1>Income Statement</h1>
        <p class="subtitle">Rent billed vs collected for <?= Html::encode($month) ?>.</p>
    </div>
    <form method="get" class="d-flex gap-2 align-items-center">
        <input type="month" name="month" value="<?= Html::encode($month) ?>" class="form-control form-control-sm" style="width:auto">
        <button type="submit" class="btn btn-sm btn-rf-outline">Apply</button>
    </form>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'Billed', 'value' => 'UGX ' . number_format($billed)],
        ['label' => 'Collected', 'value' => 'UGX ' . number_format($collected), 'class' => 'text-success'],
        ['label' => 'Arrears', 'value' => 'UGX ' . number_format($arrears), 'class' => 'text-danger'],
        ['label' => 'Collection Rate', 'value' => $rate . '%'],
    ],
]) ?>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <h2 class="rf-card-title mb-0">Payment Details</h2>
        <input type="search" class="rf-table-search" placeholder="Search..." aria-label="Search payments">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => new ArrayDataProvider(['allModels' => $payments, 'pagination' => ['pageSize' => 20]]),
        'summary' => false,
        'columns' => [
            'month_for',
            ['attribute' => 'tenant', 'value' => 'tenant.name', 'label' => 'Tenant'],
            [
                'label' => 'Amount',
                'format' => 'raw',
                'value' => fn($p) => '<span class="rf-money">UGX ' . number_format($p->amount) . '</span>',
            ],
            'due_date',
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
