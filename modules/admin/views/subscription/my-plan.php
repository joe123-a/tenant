<?php

use yii\bootstrap5\Html;

/** @var app\models\Subscription|null $subscription */
/** @var array $plans */

$this->title = 'My Subscription';
?>

<div class="rf-page-head">
    <div>
        <h1>My Plan</h1>
        <p class="subtitle">Your RentFlow subscription and available upgrades.</p>
    </div>
</div>

<?php if ($subscription): ?>
<div class="rf-card rf-plan-card mb-4">
    <div class="rf-card-body">
        <div class="d-flex justify-content-between align-items-start gap-3">
            <div>
                <span class="rf-status success mb-2 d-inline-block">Active</span>
                <h2 class="rf-card-title"><?= strtoupper(Html::encode($subscription->plan)) ?> Plan</h2>
                <p class="text-muted mb-0">
                    UGX <?= number_format($subscription->price_ugx) ?>/month · Max <?= (int)$subscription->max_units ?> units
                </p>
            </div>
            <div class="text-end">
                <small class="text-muted d-block">Valid until</small>
                <strong><?= $subscription->end_date ?: 'No expiry' ?></strong>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="rf-card mb-4">
    <div class="rf-card-body">
        <div class="rf-empty-state">
            <i class="typcn typcn-warning-outline"></i>
            <p>No active subscription. Contact <a href="mailto:admin@rentflow.ug">admin@rentflow.ug</a> to activate your plan.</p>
        </div>
    </div>
</div>
<?php endif; ?>

<h2 class="h5 fw-bold mb-3">Available Plans</h2>
<div class="row g-3">
    <?php foreach ($plans as $key => $plan): ?>
    <div class="col-md-4">
        <div class="rf-card rf-plan-card h-100">
            <div class="rf-card-body">
                <h3 class="h6 fw-bold mb-2"><?= Html::encode($plan['label']) ?></h3>
                <p class="rf-money mb-2">UGX <?= number_format($plan['price_ugx']) ?><small class="text-muted">/mo</small></p>
                <p class="text-muted small mb-0">Up to <?= (int)$plan['max_units'] ?> units</p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
