<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\User $model */

$formHtml = function () use ($model) {
    ob_start();
    $form = ActiveForm::begin();
    echo $form->field($model, 'name');
    echo $form->field($model, 'email');
    echo $form->field($model, 'phone');
    echo Html::submitButton('Save Profile', ['class' => 'btn btn-rf-primary']);
    ActiveForm::end();
    return ob_get_clean();
};

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'My Profile',
    'subtitle' => 'Update your account contact details.',
    'content' => $formHtml(),
]);
