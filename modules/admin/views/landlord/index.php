<?php

use app\widgets\grid\ActionColumn;
use app\widgets\RentFlowGrid;

/** @var yii\data\ActiveDataProvider $dataProvider */
/** @var app\models\User $createModel */
/** @var string|null $openModal */
/** @var string|null $defaultPassword */

$this->title = 'Landlords';
$createModel = $createModel ?? new \app\models\User(['role' => \app\models\User::ROLE_LANDLORD]);
?>

<div class="rf-page-head">
    <div>
        <h1>Landlords</h1>
        <p class="subtitle">Manage landlord accounts and subscriptions.</p>
    </div>
    <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createLandlordModal">
        <i class="typcn typcn-plus"></i> Add Landlord
    </button>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-table-toolbar">
        <div>
            <h2 class="rf-card-title mb-0">Landlord Accounts</h2>
            <p class="text-muted small mb-0"><?= (int)$dataProvider->totalCount ?> landlords</p>
        </div>
        <input type="search" class="rf-table-search" placeholder="Search landlords..." aria-label="Search landlords">
    </div>
    <?= RentFlowGrid::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'columns' => [
            'name',
            'phone',
            'email',
            [
                'attribute' => 'status',
                'format' => 'raw',
                'value' => fn($m) => '<span class="rf-status ' . ($m->status ? 'success' : 'neutral') . '">' . ($m->status ? 'Active' : 'Inactive') . '</span>',
            ],
        ],
    ]) ?>
</div>

<?= $this->render('_modal', ['model' => $createModel, 'defaultPassword' => $defaultPassword ?? null]) ?>

<?php if (!empty($openModal)): ?>
<?php $this->registerJs("RentFlow.openModal('{$openModal}');"); ?>
<?php endif; ?>
