<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\User $model */

$formHtml = function () use ($model) {
    ob_start();
    $form = ActiveForm::begin();
    echo $form->field($model, 'name');
    echo $form->field($model, 'phone');
    echo $form->field($model, 'email');
    echo '<label class="form-label">Password</label>';
    echo '<input type="password" name="password" class="form-control" value="landlord123">';
    echo Html::submitButton('Create Landlord', ['class' => 'btn btn-rf-primary mt-3']);
    ActiveForm::end();
    return ob_get_clean();
};

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Add Landlord',
    'subtitle' => 'Create a new landlord account on the platform.',
    'back' => ['url' => ['index']],
    'content' => $formHtml(),
]);
