<?php

use yii\bootstrap5\Html;

/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Notifications';
?>

<div class="rf-page-head">
    <div>
        <h1>Notifications</h1>
        <p class="subtitle">Alerts and updates across your account.</p>
    </div>
</div>

<?php if (empty($dataProvider->models)): ?>
<div class="rf-card">
    <div class="rf-card-body text-center text-muted py-5">No notifications yet.</div>
</div>
<?php else: ?>
    <?php foreach ($dataProvider->models as $n): ?>
    <div class="rf-card mb-2 <?= $n->is_read ? '' : 'border-primary' ?>">
        <div class="rf-card-body py-3">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <strong><?= Html::encode($n->title) ?></strong>
                <?php if (!$n->is_read): ?>
                    <span class="rf-status info">New</span>
                <?php endif; ?>
            </div>
            <p class="mb-1 small"><?= Html::encode($n->message) ?></p>
            <small class="text-muted"><?= Yii::$app->formatter->asDatetime($n->created_at) ?></small>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
