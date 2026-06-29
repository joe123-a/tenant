<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\ChangePasswordForm $model */

$formHtml = function () use ($model) {
    ob_start();
    $form = ActiveForm::begin();
    echo $form->field($model, 'current_password')->passwordInput();
    echo $form->field($model, 'new_password')->passwordInput();
    echo $form->field($model, 'confirm_password')->passwordInput();
    echo Html::submitButton('Change Password', ['class' => 'btn btn-rf-primary']);
    ActiveForm::end();
    return ob_get_clean();
};

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Change Password',
    'subtitle' => 'Use a strong password you do not use elsewhere.',
    'back' => ['label' => 'Profile', 'url' => ['profile']],
    'content' => $formHtml(),
]);
