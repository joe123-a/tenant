<?php

use app\components\NotificationService;
use yii\helpers\Html;
use yii\helpers\Url;

$user = Yii::$app->user->identity;
$module = Yii::$app->controller->module->id ?? 'site';
$controller = Yii::$app->controller->id ?? '';
$action = Yii::$app->controller->action->id ?? '';
$unread = $user ? NotificationService::getUnreadCount($user->id) : 0;

$section = $module === 'portal' ? 'Portal' : 'Admin';
$crumbTitle = $this->title ?? 'Dashboard';
?>

<header class="rf-topbar">
    <div class="d-flex align-items-center gap-3">
        <button type="button" class="rf-icon-btn rf-mobile-menu d-lg-none" aria-label="Menu">
            <i class="typcn typcn-th-menu"></i>
        </button>
        <nav class="rf-breadcrumb">
            <a href="<?= Url::to([$module === 'portal' ? '/portal/dashboard/index' : '/admin/dashboard/index']) ?>">Overview</a>
            <span class="sep">/</span>
            <span><?= Html::encode($section) ?></span>
            <span class="sep">/</span>
            <span><?= Html::encode($crumbTitle) ?></span>
        </nav>
    </div>
    <div class="rf-topbar-actions">
        <?php if ($user): ?>
        <a href="<?= Url::to([$module === 'portal' ? '/portal/dashboard/index' : '/admin/notification/index']) ?>" class="rf-icon-btn" title="Notifications">
            <i class="typcn typcn-bell"></i>
            <?php if ($unread > 0): ?><span class="rf-badge-dot"></span><?php endif; ?>
        </a>
        <a href="<?= Url::to([$module === 'portal' ? '/portal/profile/index' : '/admin/settings/profile']) ?>" class="rf-icon-btn" title="Settings">
            <i class="typcn typcn-cog-outline"></i>
        </a>
        <?php endif; ?>
    </div>
</header>
