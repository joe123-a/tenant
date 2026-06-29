<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\User $user */
/** @var app\models\Tenant $tenant */

$this->title = 'My Profile';
?>

<div class="rf-page-head">
    <div>
        <h1>My Profile</h1>
        <p class="subtitle">Update your contact details and emergency info.</p>
    </div>
    <?= Html::a('Change Password', ['password'], ['class' => 'btn btn-rf-outline']) ?>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="rf-card">
            <div class="rf-card-body">
                <?php $form = ActiveForm::begin(); ?>
                <div class="row g-3">
                    <div class="col-md-6"><?= $form->field($user, 'name') ?></div>
                    <div class="col-md-6"><?= $form->field($user, 'phone') ?></div>
                    <div class="col-12"><?= $form->field($user, 'email') ?></div>
                </div>
                <hr>
                <h6 class="fw-bold mb-3">Emergency Contact</h6>
                <div class="row g-3">
                    <div class="col-md-6"><?= $form->field($tenant, 'emergency_contact_name') ?></div>
                    <div class="col-md-6"><?= $form->field($tenant, 'emergency_contact_phone') ?></div>
                </div>
                <?= Html::submitButton('Save Profile', ['class' => 'btn btn-rf-primary']) ?>
                <?php ActiveForm::end(); ?>
            </div>
        </div>
    </div>
</div>
