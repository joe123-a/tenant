<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\TenantForm $model */
?>

<?php $form = ActiveForm::begin(); ?>

<div class="row g-3">
    <div class="col-md-6"><?= $form->field($model, 'name') ?></div>
    <div class="col-md-6"><?= $form->field($model, 'phone') ?></div>
</div>
<div class="row g-3">
    <div class="col-md-6"><?= $form->field($model, 'email') ?></div>
    <div class="col-md-6"><?= $form->field($model, 'national_id') ?></div>
</div>
<div class="row g-3">
    <div class="col-md-6"><?= $form->field($model, 'emergency_contact_name') ?></div>
    <div class="col-md-6"><?= $form->field($model, 'emergency_contact_phone') ?></div>
</div>
<?= $form->field($model, 'password')->passwordInput()->hint('Leave blank to auto-generate') ?>

<div class="d-flex gap-2 mt-4">
    <?= Html::submitButton('Register & Send SMS', ['class' => 'btn btn-rf-primary']) ?>
    <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-rf-outline']) ?>
</div>

<?php ActiveForm::end(); ?>
