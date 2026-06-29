<?php

use app\assets\RentFlowAsset;
use yii\bootstrap5\Html;
use yii\helpers\Url;

RentFlowAsset::register($this);
$illustration = Url::to('@web/web/images/rental-auth-illustration.svg');
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | RentFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php $this->head() ?>
</head>
<body class="rf-auth-page">
<?php $this->beginBody() ?>

<div class="rf-auth-shell">
    <div class="rf-auth-split">
        <aside class="rf-auth-brand" aria-hidden="false">
            <div class="rf-auth-brand-inner">
                <a href="<?= Url::to(['/site/index']) ?>" class="rf-auth-logo">
                    <span class="rf-auth-logo-icon"><i class="typcn typcn-home"></i></span>
                    <span>RentFlow</span>
                </a>

                <div class="rf-auth-illustration">
                    <img src="<?= Html::encode($illustration) ?>" alt="" width="480" height="320" loading="eager">
                </div>

                <h1 class="rf-auth-headline">
                    Your rentals, <em>managed.</em>
                </h1>
                <p class="rf-auth-tagline">
                    Manage properties, tenants, leases, and rent collection from one powerful workspace — built for landlords across East Africa.
                </p>

                <div class="rf-auth-pills">
                    <span class="rf-auth-pill"><i class="rf-auth-pill-dot"></i> Properties</span>
                    <span class="rf-auth-pill"><i class="rf-auth-pill-dot"></i> Tenants</span>
                    <span class="rf-auth-pill"><i class="rf-auth-pill-dot"></i> MoMo Payments</span>
                </div>
            </div>
        </aside>

        <main class="rf-auth-form-panel">
            <?= $content ?>
        </main>
    </div>
</div>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
