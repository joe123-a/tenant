<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\Property $model */
?>

<div class="modal fade rf-modal" id="createPropertyModal" tabindex="-1" aria-labelledby="createPropertyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php $form = ActiveForm::begin([
                'action' => ['/admin/property/create'],
                'options' => ['class' => 'rf-modal-form'],
            ]); ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createPropertyModalLabel">Add New Property</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <?= $form->field($model, 'name')->textInput(['placeholder' => 'e.g. Sunrise Apartments']) ?>
                    </div>
                    <div class="col-md-6">
                        <?= $form->field($model, 'city')->textInput(['placeholder' => 'Kampala']) ?>
                    </div>
                    <div class="col-12">
                        <?= $form->field($model, 'address')->textarea(['rows' => 2, 'placeholder' => 'Full street address']) ?>
                    </div>
                    <div class="col-12">
                        <?= $form->field($model, 'description')->textarea(['rows' => 3, 'placeholder' => 'Optional description']) ?>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-rf-outline" data-bs-dismiss="modal">Cancel</button>
                <?= Html::submitButton('Create Property', ['class' => 'btn btn-rf-primary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
