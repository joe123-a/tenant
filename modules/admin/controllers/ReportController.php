<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\models\Lease;
use app\models\MaintenanceRequest;
use app\models\Payment;
use app\models\Property;
use app\models\Unit;
use Yii;

class ReportController extends BaseController
{
    public function actionIncome($month = null)
    {
        $month = $month ?: date('Y-m');
        $ownerId = LandlordScope::getOwnerId();

        $query = Payment::find()->joinWith('lease.unit.property')
            ->where(['{{%payments}}.month_for' => $month]);
        if ($ownerId) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }
        $payments = $query->all();

        $billed = array_sum(array_column($payments, 'amount'));
        $collected = array_sum(array_map(fn($p) => $p->status === Payment::STATUS_COMPLETED ? $p->amount : 0, $payments));

        return $this->render('income', [
            'month' => $month,
            'billed' => $billed,
            'collected' => $collected,
            'arrears' => $billed - $collected,
            'rate' => $billed > 0 ? round(($collected / $billed) * 100, 1) : 0,
            'payments' => $payments,
        ]);
    }

    public function actionOccupancy()
    {
        $ownerId = LandlordScope::getOwnerId();
        $properties = Property::find();
        if ($ownerId) {
            $properties->where(['owner_id' => $ownerId]);
        }
        $data = [];
        foreach ($properties->all() as $p) {
            $data[] = [
                'property' => $p,
                'total' => $p->total_units,
                'occupied' => $p->getOccupiedCount(),
                'vacant' => $p->getVacantCount(),
                'rate' => $p->getOccupancyRate(),
            ];
        }
        return $this->render('occupancy', ['data' => $data]);
    }

    public function actionArrears()
    {
        return $this->redirect(['/admin/payment/arrears']);
    }

    public function actionLeaseExpiry($days = 30)
    {
        $ownerId = LandlordScope::getOwnerId();
        $end = date('Y-m-d', strtotime("+{$days} days"));
        $query = Lease::find()->joinWith(['tenant.user', 'unit.property'])
            ->where(['{{%leases}}.status' => Lease::STATUS_ACTIVE])
            ->andWhere(['between', '{{%leases}}.end_date', date('Y-m-d'), $end]);
        if ($ownerId) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }
        return $this->render('lease-expiry', ['leases' => $query->all(), 'days' => $days]);
    }

    public function actionMaintenance()
    {
        $ownerId = LandlordScope::getOwnerId();
        $query = MaintenanceRequest::find()->joinWith('unit.property');
        if ($ownerId) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }
        $all = $query->all();
        $counts = ['open' => 0, 'in_progress' => 0, 'resolved' => 0, 'closed' => 0];
        foreach ($all as $r) {
            $counts[$r->status] = ($counts[$r->status] ?? 0) + 1;
        }
        return $this->render('maintenance', ['requests' => $all, 'counts' => $counts]);
    }
}
