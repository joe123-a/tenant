<?php

$this->title = 'Subscription Dashboard';
?>

<div class="rf-page-head">
    <div>
        <h1>Platform Revenue</h1>
        <p class="subtitle">SaaS subscription metrics across all landlords.</p>
    </div>
</div>

<?= $this->render('@app/views/layouts/partials/rf-stat-tiles', [
    'tiles' => [
        ['label' => 'MRR', 'value' => 'UGX ' . number_format($mrr), 'class' => 'text-success'],
        ['label' => 'Active Subscriptions', 'value' => (int)$active],
        ['label' => 'Total Landlords', 'value' => (int)$landlords],
    ],
]) ?>
