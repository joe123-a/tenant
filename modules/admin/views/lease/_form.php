<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

/** @var app\models\LeaseForm $model */
/** @var app\models\Unit[] $units */
/** @var app\models\Tenant[] $tenants */
?>

<?php $form = ActiveForm::begin(); ?>

<?= $form->field($model, 'unit_id')->dropDownList(
    ArrayHelper::map($units, 'id', fn($u) => $u->property->name . ' — Unit ' . $u->unit_number . ' (UGX ' . number_format($u->rent_amount) . ')'),
    ['prompt' => 'Select vacant unit']
) ?>
<?= $form->field($model, 'tenant_id')->dropDownList(
    ArrayHelper::map($tenants, 'id', fn($t) => $t->user->name . ' (' . $t->user->phone . ')'),
    ['prompt' => 'Select tenant']
) ?>
<div class="row g-3">
    <div class="col-md-4"><?= $form->field($model, 'start_date')->input('date') ?></div>
    <div class="col-md-4"><?= $form->field($model, 'end_date')->input('date') ?></div>
    <div class="col-md-4"><?= $form->field($model, 'rent_due_day')->input('number', ['min' => 1, 'max' => 28]) ?></div>
</div>
<div class="row g-3">
    <div class="col-md-6"><?= $form->field($model, 'monthly_rent')->input('number', ['placeholder' => 'Auto-filled from unit']) ?></div>
    <div class="col-md-6"><?= $form->field($model, 'security_deposit')->input('number') ?></div>
</div>
<?= $form->field($model, 'notes')->textarea(['rows' => 3]) ?>

<div class="d-flex gap-2 mt-4">
    <?= Html::submitButton('Create Lease & Generate Payment', ['class' => 'btn btn-rf-primary']) ?>
    <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-rf-outline']) ?>
</div>

<?php ActiveForm::end(); ?>
