<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Unit $model */
/** @var app\models\Property $property */
?>

<div class="modal fade rf-modal" id="createUnitModal" tabindex="-1" aria-labelledby="createUnitModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php $form = ActiveForm::begin([
                'action' => ['/admin/unit/create', 'property_id' => $property->id],
                'options' => ['class' => 'rf-modal-form'],
            ]); ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createUnitModalLabel">Add Unit — <?= Html::encode($property->name) ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-4"><?= $form->field($model, 'unit_number')->textInput(['placeholder' => 'A1']) ?></div>
                    <div class="col-md-4"><?= $form->field($model, 'floor')->input('number') ?></div>
                    <div class="col-md-4"><?= $form->field($model, 'status')->dropDownList(\app\models\Unit::getStatuses()) ?></div>
                    <div class="col-md-4"><?= $form->field($model, 'bedrooms')->input('number') ?></div>
                    <div class="col-md-4"><?= $form->field($model, 'bathrooms')->input('number') ?></div>
                    <div class="col-md-4"><?= $form->field($model, 'rent_amount')->input('number', ['step' => '0.01']) ?></div>
                    <div class="col-12"><?= $form->field($model, 'description')->textarea(['rows' => 2]) ?></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-rf-outline" data-bs-dismiss="modal">Cancel</button>
                <?= Html::submitButton('Create Unit', ['class' => 'btn btn-rf-primary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
