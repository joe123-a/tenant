<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Payment $model */
/** @var app\models\Payment[] $pendingPayments */

$this->title = 'Record Cash Payment';
?>

<?= $this->render('@app/views/layouts/partials/rf-context-nav', [
    'items' => [
        ['label' => 'Payments', 'url' => ['index'], 'back' => true],
        ['label' => 'Record Cash'],
    ],
]) ?>

<div class="rf-page-head">
    <div>
        <h1>Record Cash Payment</h1>
        <p class="subtitle">Mark rent as received in person or via bank deposit.</p>
    </div>
</div>

<?php if (!$model->isNewRecord): ?>
<div class="rf-card">
    <div class="rf-card-body">
        <h2 class="rf-card-title">Confirm Payment</h2>
        <ul class="rf-info-list mb-4">
            <li><span class="label">Tenant</span><span class="value"><?= Html::encode($model->tenant->name ?? '') ?></span></li>
            <li><span class="label">Month</span><span class="value"><?= Html::encode($model->month_for) ?></span></li>
            <li><span class="label">Amount</span><span class="value rf-money">UGX <?= number_format($model->amount) ?></span></li>
        </ul>
        <?php $form = ActiveForm::begin(); ?>
        <?= Html::submitButton('Confirm Cash Received', ['class' => 'btn btn-rf-primary']) ?>
        <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-rf-outline ms-2']) ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php else: ?>
<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Pending Payments</h2>
            <p class="text-muted small mb-0">Select a payment to record as cash received</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search..." aria-label="Search payments">
    </div>
    <?php if (empty($pendingPayments)): ?>
    <div class="rf-card-body text-center text-muted py-5">No pending payments to record.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table rf-table mb-0">
            <thead>
                <tr>
                    <th>Tenant</th>
                    <th>Month</th>
                    <th>Amount</th>
                    <th class="rf-actions-head"></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pendingPayments as $p): ?>
                <tr>
                    <td><?= Html::encode($p->tenant->name ?? '') ?></td>
                    <td><?= Html::encode($p->month_for) ?></td>
                    <td><span class="rf-money">UGX <?= number_format($p->amount) ?></span></td>
                    <td class="rf-actions-cell">
                        <?= Html::a('Record', ['record-cash', 'id' => $p->id], ['class' => 'btn btn-sm btn-rf-primary']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>
