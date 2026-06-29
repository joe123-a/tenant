<?php

use yii\bootstrap5\Html;

/** @var string $title */
/** @var string $message */

$this->title = $title;
?>

<div class="rf-page-head">
    <div>
        <h1><?= Html::encode($title) ?></h1>
    </div>
</div>

<div class="rf-card">
    <div class="rf-card-body">
        <div class="rf-empty-state">
            <i class="typcn typcn-info-large-outline"></i>
            <p><?= Html::encode($message) ?></p>
        </div>
    </div>
</div>
