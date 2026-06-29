<?php

use yii\bootstrap5\Html;

/** @var app\models\Unit $model */
/** @var app\models\Property $property */

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Edit Unit ' . $model->unit_number,
    'subtitle' => Html::encode($property->name),
    'back' => ['url' => ['view', 'id' => $model->id]],
    'content' => $this->render('_form', ['model' => $model, 'property' => $property]),
]);
