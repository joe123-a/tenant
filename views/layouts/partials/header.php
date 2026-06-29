<?php

use yii\helpers\Html;
use yii\helpers\Url;

$user = Yii::$app->user->identity;
?>

<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
        <button class="navbar-toggler navbar-toggler align-self-center d-none d-lg-flex" type="button" data-toggle="minimize">
            <span class="typcn typcn-th-menu"></span>
        </button>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end flex-grow-1 pe-4">
        <ul class="navbar-nav navbar-nav-right ms-auto">
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                    <i class="typcn typcn-user-outline me-2"></i>
                    <span><?= $user ? Html::encode($user->name) : 'Guest' ?></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <?php if ($user): ?>
                        <span class="dropdown-item-text text-muted small"><?= Html::encode(ucfirst($user->role)) ?></span>
                        <div class="dropdown-divider"></div>
                        <?= Html::a('Logout', ['/auth/logout'], [
                            'class' => 'dropdown-item',
                            'data-method' => 'post',
                        ]) ?>
                    <?php else: ?>
                        <?= Html::a('Login', ['/auth/login'], ['class' => 'dropdown-item']) ?>
                    <?php endif; ?>
                </div>
            </li>
        </ul>
    </div>
</nav>
