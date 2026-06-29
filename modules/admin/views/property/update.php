<?php

use yii\bootstrap5\Html;

/** @var app\models\Property $model */

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Edit Property',
    'subtitle' => Html::encode($model->name),
    'back' => ['url' => ['view', 'id' => $model->id]],
    'content' => $this->render('_form', ['model' => $model]),
]);
