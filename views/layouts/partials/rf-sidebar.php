<?php

use app\components\AdminMenu;
use yii\helpers\Html;
use yii\helpers\Url;

$user = Yii::$app->user->identity;
$menuItems = AdminMenu::getItems();
$initials = $user ? strtoupper(substr($user->name, 0, 1)) : '?';
?>

<aside class="rf-sidebar" id="rfSidebar">
    <div class="rf-sidebar-brand">
        <a href="<?= Url::to(['/admin/dashboard/index']) ?>" class="rf-logo">
            <span class="rf-logo-icon"><i class="typcn typcn-home"></i></span>
            <span>RentFlow</span>
        </a>
        <button type="button" class="rf-sidebar-toggle d-lg-none" aria-label="Toggle menu">
            <i class="typcn typcn-times"></i>
        </button>
    </div>

    <div class="rf-sidebar-search">
        <input type="search" placeholder="Search anything..." id="rfSidebarSearch" autocomplete="off">
    </div>

    <nav class="rf-nav-scroll" id="rfNavList">
        <?= $this->render('rf-nav-menu', [
            'menuItems' => $menuItems,
            'menuClass' => AdminMenu::class,
        ]) ?>
    </nav>

    <?php if ($user): ?>
    <div class="rf-sidebar-user">
        <div class="rf-avatar"><?= $initials ?></div>
        <div class="rf-sidebar-user-info">
            <div class="name"><?= Html::encode($user->name) ?></div>
            <div class="email"><?= Html::encode($user->phone) ?></div>
        </div>
        <?= Html::a('<i class="typcn typcn-export-outline"></i>', ['/auth/logout'], [
            'class' => 'rf-sidebar-logout',
            'data-method' => 'post',
            'data-pjax' => '0',
            'title' => 'Logout',
        ]) ?>
    </div>
    <?php endif; ?>
</aside>
