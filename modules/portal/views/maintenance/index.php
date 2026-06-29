<?php

use yii\bootstrap5\Html;

/** @var app\models\MaintenanceRequest[] $requests */
/** @var app\models\MaintenanceRequest $createModel */
/** @var string|null $openModal */

$this->title = 'Maintenance';
$createModel = $createModel ?? new \app\models\MaintenanceRequest();
?>

<div class="rf-page-head">
    <div>
        <h1>Maintenance</h1>
        <p class="subtitle">Report issues and track repair requests.</p>
    </div>
    <button type="button" class="btn btn-rf-primary" data-bs-toggle="modal" data-bs-target="#createMaintenanceModal">
        <i class="typcn typcn-plus"></i> New Request
    </button>
</div>

<div class="rf-card rf-card-table">
    <div class="rf-datatable">
        <div class="rf-table-wrap">
            <table class="table table-sm rf-table mb-0" role="grid">
                <thead>
                    <tr class="rf-table-head-row">
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th class="rf-actions-head"></th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($requests)): ?>
                    <tr><td colspan="5">
                        <div class="rf-table-empty-wrap">
                            <div class="rf-table-empty-inner">
                                <i class="typcn typcn-folder-open"></i>
                                <p>No requests yet.</p>
                            </div>
                        </div>
                    </td></tr>
                <?php else: ?>
                    <?php foreach ($requests as $r): ?>
                    <tr class="rf-table-body-row">
                        <td class="fw-semibold"><?= Html::encode($r->title) ?></td>
                        <td><span class="rf-priority <?= Html::encode($r->priority) ?>"><?= Html::encode(ucfirst($r->priority)) ?></span></td>
                        <td>
                            <?php
                            $map = ['open' => 'warning', 'in_progress' => 'info', 'resolved' => 'success', 'closed' => 'neutral'];
                            $cls = $map[$r->status] ?? 'neutral';
                            ?>
                            <span class="rf-status <?= $cls ?>"><?= Html::encode(ucfirst(str_replace('_', ' ', $r->status))) ?></span>
                        </td>
                        <td><?= Yii::$app->formatter->asDate($r->created_at) ?></td>
                        <td class="rf-actions-cell">
                            <?= Html::a('<i class="typcn typcn-eye-outline"></i>', ['view', 'id' => $r->id], ['class' => 'rf-action-btn', 'title' => 'View']) ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (!empty($requests)): ?>
        <div class="rf-datatable-footer">
            <div class="rf-datatable-summary">Showing <strong><?= count($requests) ?></strong> request<?= count($requests) !== 1 ? 's' : '' ?></div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->render('_modal', ['model' => $createModel]) ?>

<?php if (!empty($openModal)): ?>
<?php $this->registerJs("RentFlow.openModal('{$openModal}');"); ?>
<?php endif; ?>
