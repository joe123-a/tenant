<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\User $model */
/** @var string $defaultPassword */

$defaultPassword = $defaultPassword ?? 'landlord123';
?>

<div class="modal fade rf-modal" id="createLandlordModal" tabindex="-1" aria-labelledby="createLandlordModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <?php $form = ActiveForm::begin([
                'action' => ['/admin/landlord/create'],
                'options' => ['class' => 'rf-modal-form'],
            ]); ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createLandlordModalLabel">Add Landlord</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12"><?= $form->field($model, 'name')->textInput(['placeholder' => 'Full name']) ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'phone')->textInput(['placeholder' => '+256700000000']) ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'email')->textInput(['placeholder' => 'email@example.com']) ?></div>
                    <div class="col-12">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" value="<?= Html::encode($defaultPassword) ?>">
                        <div class="form-text">Default password for new landlord login.</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-rf-outline" data-bs-dismiss="modal">Cancel</button>
                <?= Html::submitButton('Create Landlord', ['class' => 'btn btn-rf-primary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
