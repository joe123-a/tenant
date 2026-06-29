<?php

use yii\bootstrap5\Html;

/** @var app\models\Unit $model */
/** @var app\models\Property $property */

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Add Unit',
    'subtitle' => Html::encode($property->name),
    'back' => ['url' => ['index', 'property_id' => $property->id]],
    'content' => $this->render('_form', ['model' => $model, 'property' => $property]),
]);
