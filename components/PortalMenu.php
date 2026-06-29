<?php

namespace app\components;

use Yii;

class PortalMenu
{
    public static function getItems(): array
    {
        return [
            ['type' => 'section', 'title' => 'MAIN'],
            self::link('Dashboard', ['/portal/dashboard/index'], 'typcn-device-desktop', 'dashboard'),

            ['type' => 'section', 'title' => 'MY RENT'],
            self::dropdown('Payments', 'typcn-credit-card', [
                self::child('Pay Rent', ['/portal/payment/pay'], 'payment', 'pay'),
                self::child('Payment History', ['/portal/payment/index'], 'payment', 'index'),
            ]),

            ['type' => 'section', 'title' => 'MY HOME'],
            self::dropdown('Maintenance', 'typcn-wrench', [
                self::child('All Requests', ['/portal/maintenance/index'], 'maintenance', null, ['index', 'view']),
                self::child('New Repair Request', ['/portal/maintenance/create'], 'maintenance', 'create'),
            ]),

            ['type' => 'section', 'title' => 'ACCOUNT'],
            self::dropdown('Account', 'typcn-user-outline', [
                self::child('My Profile', ['/portal/profile/index'], 'profile', 'index'),
                self::child('Change Password', ['/portal/profile/password'], 'profile', 'password'),
            ]),
        ];
    }

    private static function link(string $label, array $url, string $icon, string $controller, ?string $action = null): array
    {
        return [
            'type' => 'link',
            'label' => $label,
            'url' => $url,
            'icon' => $icon,
            'controller' => $controller,
            'action' => $action,
        ];
    }

    private static function dropdown(string $label, string $icon, array $children): array
    {
        return [
            'type' => 'dropdown',
            'label' => $label,
            'icon' => $icon,
            'children' => $children,
        ];
    }

    private static function child(string $label, array $url, string $controller, ?string $action = null, array $actions = []): array
    {
        $item = self::link($label, $url, '', $controller, $action);
        if ($actions) {
            $item['actions'] = $actions;
        }
        return $item;
    }

    public static function isLinkActive(array $item): bool
    {
        $current = Yii::$app->controller;
        if (!$current || ($current->module->id ?? '') !== 'portal') {
            return false;
        }
        if ($current->id !== ($item['controller'] ?? '')) {
            return false;
        }

        $currentAction = $current->action->id;

        if (!empty($item['actions']) && is_array($item['actions'])) {
            return in_array($currentAction, $item['actions'], true);
        }

        if (isset($item['action']) && $item['action'] !== null && $item['action'] !== '') {
            return $currentAction === $item['action'];
        }

        return in_array($currentAction, ['index', 'view', 'create', 'update'], true);
    }

    public static function isDropdownActive(array $item): bool
    {
        foreach ($item['children'] ?? [] as $child) {
            if (self::isLinkActive($child)) {
                return true;
            }
        }
        return false;
    }

    /** @deprecated Use isLinkActive() */
    public static function isActive(string $controller, ?string $action = null): bool
    {
        return self::isLinkActive([
            'controller' => $controller,
            'action' => $action,
        ]);
    }
}
