<?php

/** @var app\models\Property $model */

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Add Property',
    'subtitle' => 'Register a new building or rental portfolio.',
    'back' => ['url' => ['index']],
    'content' => $this->render('_form', ['model' => $model]),
]);
