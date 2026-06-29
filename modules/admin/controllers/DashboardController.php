<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\models\Lease;
use app\models\MaintenanceRequest;
use app\models\Payment;
use app\models\Property;
use app\models\Unit;
use app\models\User;
use Yii;

class DashboardController extends BaseController
{
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        $stats = [];

        if ($user->isSuperAdmin()) {
            $stats = [
                'total_landlords' => User::find()->where(['role' => User::ROLE_LANDLORD])->count(),
                'total_properties' => Property::find()->count(),
                'total_units' => Unit::find()->count(),
                'active_leases' => Lease::find()->where(['status' => Lease::STATUS_ACTIVE])->count(),
            ];
        } else {
            $ownerId = LandlordScope::getOwnerId();
            $propertyIds = LandlordScope::getAccessiblePropertyIds();

            $totalUnits = Unit::find()->where(['property_id' => $propertyIds])->count();
            $occupiedUnits = Unit::find()->where(['property_id' => $propertyIds, 'status' => Unit::STATUS_OCCUPIED])->count();

            $monthStart = date('Y-m-01');
            $monthEnd = date('Y-m-t');

            $collected = Payment::find()
                ->joinWith('lease.unit.property')
                ->where(['{{%properties}}.owner_id' => $ownerId])
                ->andWhere(['{{%payments}}.status' => Payment::STATUS_COMPLETED])
                ->andWhere(['between', '{{%payments}}.payment_date', $monthStart, $monthEnd])
                ->sum('amount') ?: 0;

            $arrears = Payment::find()
                ->joinWith('lease.unit.property')
                ->where(['{{%properties}}.owner_id' => $ownerId])
                ->andWhere(['in', '{{%payments}}.status', [Payment::STATUS_PENDING, Payment::STATUS_OVERDUE]])
                ->andWhere(['<', '{{%payments}}.due_date', date('Y-m-d')])
                ->sum('amount') ?: 0;

            $stats = [
                'total_properties' => count($propertyIds),
                'total_units' => $totalUnits,
                'occupied_units' => $occupiedUnits,
                'occupancy_rate' => $totalUnits > 0 ? round(($occupiedUnits / $totalUnits) * 100, 1) : 0,
                'rent_collected' => $collected,
                'arrears' => $arrears,
                'open_maintenance' => MaintenanceRequest::find()
                    ->joinWith('unit.property')
                    ->where(['{{%properties}}.owner_id' => $ownerId])
                    ->andWhere(['in', '{{%maintenance_requests}}.status', ['open', 'in_progress']])
                    ->count(),
                'expiring_leases' => Lease::find()
                    ->joinWith('unit.property')
                    ->where(['{{%properties}}.owner_id' => $ownerId])
                    ->andWhere(['{{%leases}}.status' => Lease::STATUS_ACTIVE])
                    ->andWhere(['between', '{{%leases}}.end_date', date('Y-m-d'), date('Y-m-d', strtotime('+30 days'))])
                    ->count(),
            ];
        }

        $ownerId = LandlordScope::getOwnerId();

        $recentPayments = Payment::find()
            ->joinWith(['tenant.user', 'lease.unit.property'])
            ->orderBy(['{{%payments}}.created_at' => SORT_DESC])
            ->limit(8);
        if ($ownerId) {
            $recentPayments->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        $recentActivity = MaintenanceRequest::find()
            ->joinWith(['tenant.user', 'unit.property'])
            ->orderBy(['{{%maintenance_requests}}.created_at' => SORT_DESC])
            ->limit(6);
        if ($ownerId) {
            $recentActivity->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        $overduePayments = Payment::find()
            ->joinWith(['tenant.user', 'lease.unit.property'])
            ->where(['in', '{{%payments}}.status', [Payment::STATUS_PENDING, Payment::STATUS_OVERDUE]])
            ->andWhere(['<', '{{%payments}}.due_date', date('Y-m-d')])
            ->orderBy(['due_date' => SORT_ASC])
            ->limit(10);
        if ($ownerId) {
            $overduePayments->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        return $this->render('index', [
            'stats' => $stats,
            'recentPayments' => $recentPayments->all(),
            'recentActivity' => $recentActivity->all(),
            'overduePayments' => $overduePayments->all(),
        ]);
    }
}
