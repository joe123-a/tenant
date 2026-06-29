<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

/** @var app\models\MaintenanceRequest $model */

$formHtml = function () use ($model) {
    ob_start();
    $form = ActiveForm::begin();
    echo $form->field($model, 'title')->textInput(['placeholder' => 'e.g. Leaking tap in kitchen']);
    echo $form->field($model, 'description')->textarea(['rows' => 5, 'placeholder' => 'Describe the problem in detail...']);
    echo $form->field($model, 'priority')->dropDownList(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High', 'urgent' => 'Urgent']);
    echo '<div class="d-flex gap-2 mt-4">';
    echo Html::submitButton('Submit Request', ['class' => 'btn btn-rf-primary']);
    echo Html::a('Cancel', ['index'], ['class' => 'btn btn-rf-outline']);
    echo '</div>';
    ActiveForm::end();
    return ob_get_clean();
};

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'New Repair Request',
    'subtitle' => 'Describe the issue and we will assign it to your landlord.',
    'back' => ['url' => ['index']],
    'content' => $formHtml(),
]);
