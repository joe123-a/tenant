<?php

use app\components\AdminMenu;
use yii\helpers\Html;
use yii\helpers\Url;

$module = Yii::$app->controller->module->id ?? '';
$isAdmin = $module === 'admin';
$menuItems = $isAdmin ? AdminMenu::getItems() : [];
?>

<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <div class="sidebar-brand-wrapper d-flex align-items-center justify-content-center">
        <div class="sidebar-brand">
            <a href="<?= Url::to(['/admin/dashboard/index']) ?>" class="d-flex align-items-center text-decoration-none">
                <i class="typcn typcn-home-outline" style="font-size: 28px; color: #14b8a6;"></i>
                <span class="ms-2 fw-bold text-white">Rent<span style="color:#14b8a6;">Flow</span></span>
            </a>
        </div>
    </div>

    <?php if ($isAdmin && !empty($menuItems)): ?>
    <ul class="nav main-nav flex-column">
        <?php foreach ($menuItems as $item): ?>
            <?php if ($item['type'] === 'section'): ?>
                <li class="nav-section">
                    <span class="section-title"><?= Html::encode($item['title']) ?></span>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?= AdminMenu::isActive($item['controller']) ? 'active' : '' ?>"
                       href="<?= Url::to($item['url']) ?>">
                        <i class="typcn <?= Html::encode($item['icon']) ?> menu-icon"></i>
                        <span class="menu-title"><?= Html::encode($item['label']) ?></span>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
    <?php endif; ?>
</nav>

<style>
.sidebar {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    color: #e2e8f0;
    overflow-y: auto;
    max-height: calc(100vh - 60px);
}
.sidebar-brand-wrapper {
    padding: 1.25rem 1rem;
    border-bottom: 1px solid rgba(255,255,255,.08);
    position: sticky;
    top: 0;
    background: #0f172a;
    z-index: 10;
}
.nav-section { padding: .6rem 1rem .2rem; list-style: none; }
.section-title {
    font-size: .62rem;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: #64748b;
    font-weight: 700;
}
.main-nav { padding-bottom: 2rem; }
.nav-item { list-style: none; }
.nav-link {
    display: flex;
    align-items: center;
    padding: .6rem 1rem;
    color: #94a3b8;
    border-radius: 8px;
    margin: .1rem .6rem;
    text-decoration: none;
    font-size: .875rem;
    transition: all .2s;
}
.nav-link:hover, .nav-link.active {
    background: rgba(20,184,166,.15);
    color: #14b8a6;
}
.nav-link.active { font-weight: 600; }
.menu-icon { font-size: 1.15rem; margin-right: 10px; width: 22px; text-align: center; flex-shrink: 0; }
.menu-title { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sidebar::-webkit-scrollbar { width: 4px; }
.sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
</style>
