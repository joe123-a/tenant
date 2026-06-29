<?php

/** @var app\models\LeaseForm $model */
/** @var app\models\Unit[] $units */
/** @var app\models\Tenant[] $tenants */

echo $this->render('@app/views/layouts/partials/rf-form-page', [
    'title' => 'New Lease Agreement',
    'subtitle' => 'Assign a tenant to a vacant unit and generate the first payment.',
    'back' => ['url' => ['index']],
    'content' => $this->render('_form', compact('model', 'units', 'tenants')),
]);
