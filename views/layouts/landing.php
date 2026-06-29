<?php

use app\assets\LandingAsset;
use yii\bootstrap5\Html;
use yii\helpers\Url;

LandingAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="RentFlow — modern rental management for landlords across East Africa. Properties, tenants, MoMo payments, and reports in one place.">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?> | RentFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php $this->head() ?>
</head>
<body class="rf-landing">
<?php $this->beginBody() ?>

<header class="rf-landing-nav" id="top">
    <div class="rf-landing-container">
    <div class="rf-landing-nav-inner">
        <a href="<?= Url::to(['/site/index']) ?>" class="rf-landing-logo">
            <span class="rf-landing-logo-icon"><i class="typcn typcn-home"></i></span>
            RentFlow
        </a>
        <nav class="rf-landing-menu" id="landingMenu" aria-label="Main">
            <a href="#features">Features</a>
            <a href="#how-it-works">How it works</a>
            <a href="#pricing">Pricing</a>
            <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-nav-signin">Sign in</a>
            <a href="<?= Url::to(['/auth/login']) ?>" class="rf-landing-btn rf-landing-btn-primary rf-landing-btn-sm">Get started</a>
        </nav>
        <button type="button" class="rf-landing-nav-toggle" id="landingNavToggle" aria-label="Toggle menu">
            <i class="typcn typcn-th-menu"></i>
        </button>
    </div>
    </div>
</header>

<?= $content ?>

<footer class="rf-landing-footer">
    <div class="rf-landing-container">
        <div class="rf-landing-footer-grid">
            <div class="rf-landing-footer-brand">
                <a href="<?= Url::to(['/site/index']) ?>" class="rf-landing-logo rf-landing-logo-footer">
                    <span class="rf-landing-logo-icon"><i class="typcn typcn-home"></i></span>
                    RentFlow
                </a>
                <p class="rf-landing-footer-about">
                    Rental management software built for landlords, property managers, and tenants across Uganda and East Africa.
                </p>
            </div>
            <div class="rf-landing-footer-col">
                <h6 class="rf-landing-footer-title">Product</h6>
                <ul class="rf-landing-footer-links">
                    <li><a href="#features">Features</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="<?= Url::to(['/auth/login']) ?>">Sign in</a></li>
                </ul>
            </div>
            <div class="rf-landing-footer-col">
                <h6 class="rf-landing-footer-title">Portals</h6>
                <ul class="rf-landing-footer-links">
                    <li><a href="<?= Url::to(['/admin']) ?>">Landlord Admin</a></li>
                    <li><a href="<?= Url::to(['/portal']) ?>">Tenant Portal</a></li>
                </ul>
            </div>
            <div class="rf-landing-footer-col">
                <h6 class="rf-landing-footer-title">Contact</h6>
                <ul class="rf-landing-footer-links">
                    <li><a href="mailto:hello@rentflow.ug">hello@rentflow.ug</a></li>
                    <li><a href="mailto:support@rentflow.ug">support@rentflow.ug</a></li>
                    <li>Kampala, Uganda</li>
                </ul>
            </div>
        </div>
        <div class="rf-landing-footer-bottom">
            <span>&copy; <?= date('Y') ?> RentFlow. All rights reserved.</span>
            <span>Built for East African property teams</span>
        </div>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
