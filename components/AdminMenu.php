<?php

namespace app\components;

use app\models\User;
use Yii;

/**
 * Central navigation definition for RentFlow admin sidebar.
 */
class AdminMenu
{
    public static function getItems(): array
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return [];
        }

        $items = [];

        $items[] = self::section('MAIN');
        $items = array_merge($items, self::filter([
            self::link('Dashboard', ['/admin/dashboard/index'], 'typcn-device-desktop', 'dashboard'),
        ], $user));

        $items[] = self::section('PROPERTY MANAGEMENT');
        $items = array_merge($items, self::filter([
            self::dropdown('Properties', 'typcn-business-card', [
                self::child('All Properties', ['/admin/property/index'], 'property'),
                self::child('Units', ['/admin/unit/index'], 'unit'),
                self::child('Tenants', ['/admin/tenant/index'], 'tenant', null, ['manageTenants']),
                self::child('Leases', ['/admin/lease/index'], 'lease', null, ['manageLeases']),
            ]),
        ], $user));

        $items[] = self::section('PAYMENTS');
        $items = array_merge($items, self::filter([
            self::dropdown('Payments', 'typcn-credit-card', [
                self::child('All Payments', ['/admin/payment/index'], 'payment', 'index', ['viewPayments']),
                self::child('Collect MoMo', ['/admin/payment/collect-momo'], 'payment', 'collect-momo', ['recordPayment']),
                self::child('Record Cash', ['/admin/payment/record-cash'], 'payment', 'record-cash', ['recordPayment']),
                self::child('Arrears Report', ['/admin/payment/arrears'], 'payment', 'arrears', ['viewPayments']),
            ]),
        ], $user));

        $items[] = self::section('MAINTENANCE');
        $items = array_merge($items, self::filter([
            self::link('Requests', ['/admin/maintenance/index'], 'typcn-wrench', 'maintenance', ['manageMaintenance']),
        ], $user));

        $items[] = self::section('REPORTS & ANALYTICS');
        $items = array_merge($items, self::filter([
            self::dropdown('Reports', 'typcn-chart-bar', [
                self::child('Income Statement', ['/admin/report/income'], 'report', 'income', ['viewReports']),
                self::child('Occupancy', ['/admin/report/occupancy'], 'report', 'occupancy', ['viewReports']),
                self::child('Arrears', ['/admin/report/arrears'], 'report', 'arrears', ['viewReports']),
                self::child('Lease Expiry', ['/admin/report/lease-expiry'], 'report', 'lease-expiry', ['viewReports']),
                self::child('Maintenance Summary', ['/admin/report/maintenance'], 'report', 'maintenance', ['viewReports']),
            ]),
        ], $user));

        $items[] = self::section('COMMUNICATIONS');
        $items = array_merge($items, self::filter([
            self::dropdown('Communications', 'typcn-bell', [
                self::child('Notifications', ['/admin/notification/index'], 'notification', 'index'),
                self::child('SMS Log', ['/admin/notification/sms-log'], 'notification', 'sms-log', ['manageSystem']),
            ]),
        ], $user));

        if ($user->isLandlord() || $user->isSuperAdmin()) {
            $items[] = self::section('TEAM');
            $items = array_merge($items, self::filter([
                self::link('Managers', ['/admin/manager/index'], 'typcn-user-add', 'manager', ['manageOwnProperties']),
            ], $user));
        }

        if ($user->isLandlord()) {
            $items[] = self::section('MY SUBSCRIPTION');
            $items = array_merge($items, self::filter([
                self::link('My Plan', ['/admin/subscription/my-plan'], 'typcn-star', 'subscription', [], 'my-plan'),
            ], $user));
        }

        if ($user->isSuperAdmin()) {
            $items[] = self::section('PLATFORM ADMIN');
            $items = array_merge($items, self::filter([
                self::dropdown('Platform Admin', 'typcn-spanner-outline', [
                    self::child('Landlords', ['/admin/landlord/index'], 'landlord', 'index', ['manageLandlords']),
                    self::child('Subscriptions', ['/admin/subscription/index'], 'subscription', 'index', ['manageSubscriptions']),
                    self::child('Subscription Dashboard', ['/admin/subscription/dashboard'], 'subscription', 'dashboard', ['manageSubscriptions']),
                    self::child('Audit Log', ['/admin/security/audit-log'], 'security', 'audit-log', ['manageSystem']),
                    self::child('Login History', ['/admin/security/login-history'], 'security', 'login-history', ['manageSystem']),
                    self::child('Failed Logins', ['/admin/security/failed-logins'], 'security', 'failed-logins', ['manageSystem']),
                ]),
            ], $user));
        }

        $items[] = self::section('SETTINGS');
        $items = array_merge($items, self::filter([
            self::dropdown('Settings', 'typcn-cog-outline', [
                self::child('My Profile', ['/admin/settings/profile'], 'settings', 'profile'),
                self::child('Change Password', ['/admin/settings/password'], 'settings', 'password'),
            ]),
        ], $user));

        return self::pruneEmptySections($items);
    }

    private static function section(string $title): array
    {
        return ['type' => 'section', 'title' => $title];
    }

    private static function link(string $label, array $url, string $icon, string $controller, array $permissions = [], ?string $action = null): array
    {
        return [
            'type' => 'link',
            'label' => $label,
            'url' => $url,
            'icon' => $icon,
            'controller' => $controller,
            'action' => $action,
            'permissions' => $permissions,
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

    private static function child(string $label, array $url, string $controller, ?string $action = null, array $permissions = []): array
    {
        return self::link($label, $url, '', $controller, $permissions, $action);
    }

    private static function filter(array $items, User $user): array
    {
        $result = [];
        foreach ($items as $item) {
            if ($item['type'] === 'section') {
                $result[] = $item;
                continue;
            }
            if ($item['type'] === 'dropdown') {
                $children = self::filter($item['children'], $user);
                if (!empty($children)) {
                    $item['children'] = $children;
                    $result[] = $item;
                }
                continue;
            }
            if (empty($item['permissions'])) {
                $result[] = $item;
                continue;
            }
            foreach ($item['permissions'] as $perm) {
                if (Yii::$app->user->can($perm)) {
                    $result[] = $item;
                    break;
                }
            }
        }
        return $result;
    }

    private static function pruneEmptySections(array $items): array
    {
        $result = [];
        $pendingSection = null;

        foreach ($items as $item) {
            if ($item['type'] === 'section') {
                $pendingSection = $item;
                continue;
            }
            if ($pendingSection !== null) {
                $result[] = $pendingSection;
                $pendingSection = null;
            }
            $result[] = $item;
        }

        return $result;
    }

    public static function isLinkActive(array $item): bool
    {
        $current = Yii::$app->controller;
        if (!$current || ($current->module->id ?? '') !== 'admin') {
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
