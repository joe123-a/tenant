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
    echo '<div class="d-flex gap-2 mt-4">';
    echo Html::submitButton('Update Password', ['class' => 'btn btn-rf-primary']);
    echo Html::a('Cancel', ['index'], ['class' => 'btn btn-rf-outline']);
    echo '</div>';
    ActiveForm::end();
    return ob_get_clean();
};

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Change Password',
    'subtitle' => 'Keep your tenant portal account secure.',
    'back' => ['url' => ['index']],
    'content' => $formHtml(),
]);
