<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Unit $model */
/** @var app\models\Property $property */
?>

<?php $form = ActiveForm::begin(); ?>

<div class="row g-3">
    <div class="col-md-4"><?= $form->field($model, 'unit_number') ?></div>
    <div class="col-md-4"><?= $form->field($model, 'floor')->input('number') ?></div>
    <div class="col-md-4"><?= $form->field($model, 'status')->dropDownList(\app\models\Unit::getStatuses()) ?></div>
</div>

<div class="row g-3">
    <div class="col-md-4"><?= $form->field($model, 'bedrooms')->input('number') ?></div>
    <div class="col-md-4"><?= $form->field($model, 'bathrooms')->input('number') ?></div>
    <div class="col-md-4"><?= $form->field($model, 'rent_amount')->input('number', ['step' => '0.01']) ?></div>
</div>

<?= $form->field($model, 'description')->textarea(['rows' => 3]) ?>

<div class="d-flex gap-2 mt-4">
    <?= Html::submitButton($model->isNewRecord ? 'Create Unit' : 'Save Changes', ['class' => 'btn btn-rf-primary']) ?>
    <?= Html::a('Cancel', ['index', 'property_id' => $property->id], ['class' => 'btn btn-rf-outline']) ?>
</div>

<?php ActiveForm::end(); ?>
