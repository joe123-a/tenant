<?php

namespace app\components;

use app\models\LandlordSubscription;
use app\models\Property;
use app\models\Unit;
use Yii;

class SubscriptionService
{
    public static function getCurrentPlan(int $landlordId): ?LandlordSubscription
    {
        return LandlordSubscription::find()
            ->where(['landlord_id' => $landlordId, 'status' => 'active'])
            ->orderBy(['id' => SORT_DESC])
            ->one();
    }

    public static function isSubscriptionActive(int $landlordId): bool
    {
        $sub = self::getCurrentPlan($landlordId);
        return $sub && $sub->isActive();
    }

    public static function canAddUnit(int $landlordId): bool
    {
        $sub = self::getCurrentPlan($landlordId);
        if (!$sub || !$sub->isActive()) {
            return false;
        }
        $count = Unit::find()
            ->joinWith('property')
            ->where(['{{%properties}}.owner_id' => $landlordId])
            ->count();
        return $count < $sub->max_units;
    }

    public static function isFeatureAllowed(int $landlordId, string $feature): bool
    {
        $sub = self::getCurrentPlan($landlordId);
        if (!$sub || !$sub->isActive()) {
            return false;
        }
        $features = [
            'basic' => ['reports_basic'],
            'standard' => ['reports_basic', 'momo_payments', 'sms_alerts'],
            'pro' => ['reports_basic', 'momo_payments', 'sms_alerts', 'maintenance', 'reports_pdf'],
            'agency' => ['reports_basic', 'momo_payments', 'sms_alerts', 'maintenance', 'reports_pdf', 'api_access'],
        ];
        $planFeatures = $features[$sub->plan] ?? [];
        return in_array($feature, $planFeatures, true);
    }
}
