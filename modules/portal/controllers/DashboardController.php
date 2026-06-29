<?php

namespace app\modules\portal\controllers;

use app\models\MaintenanceRequest;
use app\models\Payment;
use app\models\Tenant;
use Yii;

class DashboardController extends BaseController
{
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        $tenant = Tenant::findOne(['user_id' => $user->id]);
        $lease = $tenant ? $tenant->activeLease : null;

        $stats = [
            'balance' => 0,
            'next_due' => null,
            'next_amount' => 0,
            'paid_this_year' => 0,
            'open_maintenance' => 0,
            'total_payments' => 0,
            'lease_days_left' => null,
        ];

        $nextPayment = null;
        $recentPayments = [];
        $openRequests = [];

        if ($tenant) {
            $stats['open_maintenance'] = (int) MaintenanceRequest::find()
                ->where(['tenant_id' => $tenant->id])
                ->andWhere(['in', 'status', ['open', 'in_progress']])
                ->count();

            $stats['total_payments'] = (int) Payment::find()
                ->where(['tenant_id' => $tenant->id])
                ->count();
        }

        if ($lease) {
            $nextPayment = Payment::find()
                ->where(['lease_id' => $lease->id])
                ->andWhere(['in', 'status', [Payment::STATUS_PENDING, Payment::STATUS_OVERDUE]])
                ->orderBy(['due_date' => SORT_ASC])
                ->one();

            $stats['balance'] = Payment::find()
                ->where(['lease_id' => $lease->id])
                ->andWhere(['in', 'status', [Payment::STATUS_PENDING, Payment::STATUS_OVERDUE]])
                ->sum('amount') ?: 0;

            $stats['next_due'] = $nextPayment ? $nextPayment->due_date : null;
            $stats['next_amount'] = $nextPayment ? $nextPayment->amount : 0;
            $stats['lease_days_left'] = $lease->getDaysRemaining();

            $stats['paid_this_year'] = Payment::find()
                ->where(['lease_id' => $lease->id, 'status' => Payment::STATUS_COMPLETED])
                ->andWhere(['>=', 'payment_date', date('Y-01-01')])
                ->sum('amount') ?: 0;

            $recentPayments = Payment::find()
                ->where(['tenant_id' => $tenant->id])
                ->orderBy(['due_date' => SORT_DESC])
                ->limit(5)
                ->all();

            $openRequests = MaintenanceRequest::find()
                ->where(['tenant_id' => $tenant->id])
                ->andWhere(['in', 'status', ['open', 'in_progress']])
                ->orderBy(['created_at' => SORT_DESC])
                ->limit(3)
                ->all();
        }

        return $this->render('index', [
            'tenant' => $tenant,
            'lease' => $lease,
            'stats' => $stats,
            'nextPayment' => $nextPayment,
            'recentPayments' => $recentPayments,
            'openRequests' => $openRequests,
        ]);
    }
}
