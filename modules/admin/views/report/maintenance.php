<?php

/** @var array $counts */

$this->title = 'Maintenance Summary';
$total = array_sum($counts);
$statusMap = ['open' => 'warning', 'in_progress' => 'info', 'resolved' => 'success', 'closed' => 'neutral'];
?>

<div class="rf-page-head">
    <div>
        <h1>Maintenance Summary</h1>
        <p class="subtitle">Request volume by status across your properties.</p>
    </div>
    <?= \yii\bootstrap5\Html::a('View Requests', ['/admin/maintenance/index'], ['class' => 'btn btn-rf-outline']) ?>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => array_merge(
        [['label' => 'Total Requests', 'value' => $total]],
        array_map(fn($status, $count) => [
            'label' => ucfirst(str_replace('_', ' ', $status)),
            'value' => $count,
            'class' => isset($statusMap[$status]) ? 'text-' . ($status === 'resolved' ? 'success' : ($status === 'open' ? 'warning' : '')) : '',
        ], array_keys($counts), $counts)
    ),
]) ?>

<div class="rf-card">
    <div class="rf-card-body">
        <h2 class="rf-card-title">Status Breakdown</h2>
        <?php if ($total === 0): ?>
        <p class="text-muted mb-0">No maintenance requests recorded yet.</p>
        <?php else: ?>
        <div class="row g-3">
            <?php foreach ($counts as $status => $count): ?>
            <div class="col-md-3 col-6">
                <div class="rf-stat-tile text-center">
                    <span class="rf-stat-tile-value"><?= (int)$count ?></span>
                    <span class="rf-stat-tile-label">
                        <span class="rf-status <?= $statusMap[$status] ?? 'neutral' ?>"><?= ucfirst(str_replace('_', ' ', $status)) ?></span>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
