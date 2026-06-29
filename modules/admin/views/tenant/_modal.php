<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\TenantForm $model */
?>

<div class="modal fade rf-modal" id="createTenantModal" tabindex="-1" aria-labelledby="createTenantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php $form = ActiveForm::begin([
                'action' => ['/admin/tenant/create'],
                'options' => ['class' => 'rf-modal-form'],
            ]); ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createTenantModalLabel">Register Tenant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6"><?= $form->field($model, 'name')->textInput(['placeholder' => 'Full name']) ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'phone')->textInput(['placeholder' => '+256700000000']) ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'email')->textInput(['placeholder' => 'email@example.com']) ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'national_id')->textInput() ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'emergency_contact_name') ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'emergency_contact_phone') ?></div>
                    <div class="col-12"><?= $form->field($model, 'password')->passwordInput()->hint('Leave blank to auto-generate') ?></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-rf-outline" data-bs-dismiss="modal">Cancel</button>
                <?= Html::submitButton('Register & Send SMS', ['class' => 'btn btn-rf-primary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
