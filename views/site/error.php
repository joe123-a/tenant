<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\bootstrap5\Html;

$this->title = $name;
$isAppShell = str_contains($this->context->layout ?? '', 'modules/admin')
    || str_contains($this->context->layout ?? '', 'modules/portal');
?>

<?php if ($isAppShell): ?>
<div class="rf-page-head">
    <div>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="subtitle">Something went wrong while processing your request.</p>
    </div>
</div>

<div class="rf-card">
    <div class="rf-card-body">
        <div class="alert alert-danger mb-3">
            <?= nl2br(Html::encode($message)) ?>
        </div>
        <p class="text-muted small mb-0">
            If you believe this is a mistake, try going back or contact support.
        </p>
        <div class="mt-4">
            <?= Html::a('Go Back', 'javascript:history.back()', ['class' => 'btn btn-rf-outline me-2']) ?>
            <?= Html::a('Dashboard', ['/admin/dashboard/index'], ['class' => 'btn btn-rf-primary']) ?>
        </div>
    </div>
</div>
<?php else: ?>
<div class="site-error">
    <h1><?= Html::encode($this->title) ?></h1>
    <div class="alert alert-danger">
        <?= nl2br(Html::encode($message)) ?>
    </div>
    <p>The above error occurred while the Web server was processing your request.</p>
    <p>Please contact us if you think this is a server error. Thank you.</p>
</div>
<?php endif; ?>
