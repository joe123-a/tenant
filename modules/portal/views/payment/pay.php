<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Payment|null $payment */

$this->title = 'Pay Rent';
?>

<div class="rf-page-head">
    <div>
        <h1>Pay Rent</h1>
        <p class="subtitle">Secure mobile money payment.</p>
    </div>
</div>

<?php if (!$payment): ?>
<div class="rf-card">
    <div class="rf-card-body text-center py-5">
        <i class="typcn typcn-tick-outline text-success" style="font-size:3rem"></i>
        <h5 class="mt-3 fw-bold">All Caught Up!</h5>
        <p class="text-muted mb-0">No pending rent payment at this time.</p>
    </div>
</div>
<?php else: ?>
<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="rf-card">
            <div class="rf-card-body text-center">
                <small class="text-muted">Amount Due — <?= Html::encode($payment->month_for) ?></small>
                <h2 class="fw-bold mb-1" style="color:var(--rf-danger)">UGX <?= number_format($payment->amount) ?></h2>
                <small class="text-muted d-block mb-4">Due by <?= Html::encode($payment->due_date) ?></small>
                <?php $form = ActiveForm::begin(); ?>
                <label class="form-label text-start w-100">Payment Method</label>
                <select name="method" class="form-select mb-4">
                    <option value="momo_mtn">MTN Mobile Money (077/078)</option>
                    <option value="momo_airtel">Airtel Money (070/075)</option>
                </select>
                <div class="d-grid">
                    <?= Html::submitButton('Pay UGX ' . number_format($payment->amount), ['class' => 'btn btn-rf-primary btn-lg']) ?>
                </div>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
