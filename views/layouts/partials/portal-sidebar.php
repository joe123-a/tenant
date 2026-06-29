<?php

use app\components\PortalMenu;
use yii\helpers\Html;
use yii\helpers\Url;
?>

<nav class="sidebar sidebar-offcanvas portal-sidebar" id="sidebar">
    <div class="sidebar-brand-wrapper d-flex align-items-center justify-content-center">
        <div class="sidebar-brand">
            <a href="<?= Url::to(['/portal/dashboard/index']) ?>" class="d-flex align-items-center text-decoration-none">
                <i class="typcn typcn-home-outline" style="font-size: 28px; color: #3b82f6;"></i>
                <span class="ms-2 fw-bold text-white">Rent<span style="color:#3b82f6;">Flow</span></span>
            </a>
            <small class="d-block text-center mt-1" style="color:#64748b;font-size:.65rem;letter-spacing:1px;">TENANT PORTAL</small>
        </div>
    </div>

    <ul class="nav main-nav flex-column">
        <?php foreach (PortalMenu::getItems() as $item): ?>
            <?php if ($item['type'] === 'section'): ?>
                <li class="nav-section">
                    <span class="section-title"><?= Html::encode($item['title']) ?></span>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link <?= PortalMenu::isActive($item['controller'], $item['action'] ?? null) ? 'active' : '' ?>"
                       href="<?= Url::to($item['url']) ?>">
                        <i class="typcn <?= Html::encode($item['icon']) ?> menu-icon"></i>
                        <span class="menu-title"><?= Html::encode($item['label']) ?></span>
                    </a>
                </li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>
</nav>

<style>
.portal-sidebar {
    background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
    color: #e2e8f0;
    overflow-y: auto;
    max-height: calc(100vh - 60px);
}
.portal-sidebar .sidebar-brand-wrapper {
    padding: 1.25rem 1rem;
    border-bottom: 1px solid rgba(255,255,255,.08);
    position: sticky;
    top: 0;
    background: #0f172a;
    z-index: 10;
}
.portal-sidebar .nav-section { padding: .6rem 1rem .2rem; list-style: none; }
.portal-sidebar .section-title {
    font-size: .62rem;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    color: #64748b;
    font-weight: 700;
}
.portal-sidebar .main-nav { padding-bottom: 2rem; }
.portal-sidebar .nav-item { list-style: none; }
.portal-sidebar .nav-link {
    display: flex;
    align-items: center;
    padding: .65rem 1rem;
    color: #94a3b8;
    border-radius: 8px;
    margin: .1rem .6rem;
    text-decoration: none;
    font-size: .875rem;
    transition: all .2s;
}
.portal-sidebar .nav-link:hover,
.portal-sidebar .nav-link.active {
    background: rgba(59,130,246,.15);
    color: #3b82f6;
}
.portal-sidebar .nav-link.active { font-weight: 600; }
.portal-sidebar .menu-icon {
    font-size: 1.15rem;
    margin-right: 10px;
    width: 22px;
    text-align: center;
    flex-shrink: 0;
}
.portal-sidebar .menu-title { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.portal-sidebar::-webkit-scrollbar { width: 4px; }
.portal-sidebar::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
</style>
