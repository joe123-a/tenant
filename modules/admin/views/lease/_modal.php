<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

/** @var app\models\LeaseForm $model */
/** @var app\models\Unit[] $units */
/** @var app\models\Tenant[] $tenants */
?>

<div class="modal fade rf-modal" id="createLeaseModal" tabindex="-1" aria-labelledby="createLeaseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <?php $form = ActiveForm::begin([
                'action' => ['/admin/lease/create'],
                'options' => ['class' => 'rf-modal-form'],
            ]); ?>
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="createLeaseModalLabel">New Lease Agreement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-12">
                        <?= $form->field($model, 'unit_id')->dropDownList(
                            ArrayHelper::map($units, 'id', fn($u) => $u->property->name . ' — Unit ' . $u->unit_number . ' (UGX ' . number_format($u->rent_amount) . ')'),
                            ['prompt' => 'Select vacant unit']
                        ) ?>
                    </div>
                    <div class="col-12">
                        <?= $form->field($model, 'tenant_id')->dropDownList(
                            ArrayHelper::map($tenants, 'id', fn($t) => $t->user->name . ' (' . $t->user->phone . ')'),
                            ['prompt' => 'Select tenant']
                        ) ?>
                    </div>
                    <div class="col-md-4"><?= $form->field($model, 'start_date')->input('date') ?></div>
                    <div class="col-md-4"><?= $form->field($model, 'end_date')->input('date') ?></div>
                    <div class="col-md-4"><?= $form->field($model, 'rent_due_day')->input('number', ['min' => 1, 'max' => 28]) ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'monthly_rent')->input('number', ['placeholder' => 'Auto-filled from unit']) ?></div>
                    <div class="col-md-6"><?= $form->field($model, 'security_deposit')->input('number') ?></div>
                    <div class="col-12"><?= $form->field($model, 'notes')->textarea(['rows' => 2]) ?></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-rf-outline" data-bs-dismiss="modal">Cancel</button>
                <?= Html::submitButton('Create Lease', ['class' => 'btn btn-rf-primary']) ?>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
