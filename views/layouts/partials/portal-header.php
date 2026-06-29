<?php

use app\components\NotificationService;
use yii\helpers\Html;
use yii\helpers\Url;

$user = Yii::$app->user->identity;
$unreadCount = $user ? NotificationService::getUnreadCount($user->id) : 0;
?>

<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row portal-navbar">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <button class="navbar-toggler navbar-toggler align-self-center d-lg-none" type="button" data-toggle="offcanvas">
            <span class="typcn typcn-th-menu"></span>
        </button>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end flex-grow-1 pe-4">
        <ul class="navbar-nav me-auto ms-3 d-none d-md-flex">
            <li class="nav-item">
                <span class="nav-link text-muted small">
                    <i class="typcn typcn-home-outline me-1"></i> Tenant Portal
                </span>
            </li>
        </ul>
        <ul class="navbar-nav navbar-nav-right ms-auto">
            <li class="nav-item dropdown d-flex me-2">
                <a class="nav-link count-indicator d-flex align-items-center" href="<?= Url::to(['/portal/dashboard/index']) ?>">
                    <i class="typcn typcn-bell"></i>
                    <?php if ($unreadCount > 0): ?>
                        <span class="count bg-danger"><?= $unreadCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                    <i class="typcn typcn-user-outline me-2"></i>
                    <span><?= $user ? Html::encode($user->name) : 'Guest' ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <?php if ($user): ?>
                        <span class="dropdown-item-text text-muted small">Tenant Account</span>
                        <div class="dropdown-divider"></div>
                        <?= Html::a('My Profile', ['/portal/profile/index'], ['class' => 'dropdown-item']) ?>
                        <?= Html::a('Pay Rent', ['/portal/payment/pay'], ['class' => 'dropdown-item']) ?>
                        <div class="dropdown-divider"></div>
                        <?= Html::a('Logout', ['/auth/logout'], ['class' => 'dropdown-item', 'data-method' => 'post']) ?>
                    <?php else: ?>
                        <?= Html::a('Login', ['/auth/login'], ['class' => 'dropdown-item']) ?>
                    <?php endif; ?>
                </div>
            </li>
        </ul>
    </div>
</nav>
