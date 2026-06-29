<?php

use yii\bootstrap5\Html;

/** @var app\models\User[] $managers */
/** @var app\models\Property[] $properties */
/** @var app\models\PropertyManager[] $assignments */
/** @var app\models\User $createModel */
/** @var string|null $openModal */
/** @var string|null $defaultPassword */

$this->title = 'Managers';
$createModel = $createModel ?? new \app\models\User(['role' => \app\models\User::ROLE_MANAGER]);
?>

<div class="rf-page-head">
    <div>
        <h1>Property Managers</h1>
        <p class="subtitle">Assign managers to properties.</p>
    </div>
    <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createManagerModal">
        <i class="typcn typcn-plus"></i> Add Manager
    </button>
</div>

<div class="rf-card mb-4">
    <div class="rf-card-body">
        <h2 class="rf-card-title">Assign Manager</h2>
        <?= Html::beginForm(['assign'], 'post', ['class' => 'row g-3 align-items-end']) ?>
        <div class="col-md-5">
            <label class="form-label">Manager</label>
            <select name="manager_id" class="form-select">
                <?php foreach ($managers as $m): ?>
                    <option value="<?= $m->id ?>"><?= Html::encode($m->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label">Property</label>
            <select name="property_id" class="form-select">
                <?php foreach ($properties as $p): ?>
                    <option value="<?= $p->id ?>"><?= Html::encode($p->name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <?= Html::submitButton('Assign', ['class' => 'btn btn-rf-primary w-100']) ?>
        </div>
        <?= Html::endForm() ?>
    </div>
</div>

<div class="rf-card">
    <div class="rf-card-body">
        <h2 class="rf-card-title">Current Assignments</h2>
        <?php if (empty($assignments)): ?>
            <p class="text-muted mb-0">No assignments yet.</p>
        <?php else: ?>
            <ul class="list-unstyled mb-0">
                <?php foreach ($assignments as $a): ?>
                    <li class="rf-activity-item">
                        <div class="rf-activity-icon blue"><i class="typcn typcn-user"></i></div>
                        <div>
                            <div class="fw-semibold"><?= Html::encode($a->manager->name ?? '') ?></div>
                            <div class="text-muted small"><?= Html::encode($a->property->name ?? '') ?></div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<?= $this->render('_modal', ['model' => $createModel, 'defaultPassword' => $defaultPassword ?? null]) ?>

<?php if (!empty($openModal)): ?>
<?php $this->registerJs("RentFlow.openModal('{$openModal}');"); ?>
<?php endif; ?>
