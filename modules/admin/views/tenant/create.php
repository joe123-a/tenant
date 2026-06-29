<?php

/** @var app\models\TenantForm $model */

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'Register Tenant',
    'subtitle' => 'Add a new tenant and send login credentials via SMS.',
    'back' => ['url' => ['index']],
    'content' => $this->render('_form', ['model' => $model]),
]);
