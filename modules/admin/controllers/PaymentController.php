<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\components\NotificationService;
use app\models\Payment;
use app\models\PaymentSearch;
use Yii;
use yii\web\NotFoundHttpException;

class PaymentController extends BaseController
{
    public function actionIndex()
    {
        $searchModel = new PaymentSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionRecordCash($id = null)
    {
        if ($id) {
            $payment = $this->findModel($id);
            if (Yii::$app->request->isPost) {
                $payment->method = 'cash';
                $payment->status = Payment::STATUS_COMPLETED;
                $payment->payment_date = date('Y-m-d');
                $payment->transaction_ref = 'CASH-' . time();
                $payment->save(false);
                if ($payment->tenant && $payment->tenant->user) {
                    NotificationService::create($payment->tenant->user_id, 'payment_received', 'Payment Received',
                        'Your rent payment of UGX ' . number_format($payment->amount) . ' was received.');
                }
                Yii::$app->session->setFlash('success', 'Cash payment recorded.');
                return $this->redirect(['index']);
            }
            return $this->render('record-cash', ['model' => $payment, 'pendingPayments' => []]);
        }

        $payment = new Payment();

        if ($payment->load(Yii::$app->request->post())) {
            $payment->method = 'cash';
            $payment->status = Payment::STATUS_COMPLETED;
            $payment->payment_date = date('Y-m-d');
            $payment->transaction_ref = 'CASH-' . time();
            if ($payment->save()) {
                if ($payment->tenant && $payment->tenant->user) {
                    NotificationService::create($payment->tenant->user_id, 'payment_received', 'Payment Received',
                        'Your rent payment of UGX ' . number_format($payment->amount) . ' was received.');
                }
                Yii::$app->session->setFlash('success', 'Cash payment recorded.');
                return $this->redirect(['index']);
            }
        }

        $ownerId = LandlordScope::getOwnerId();
        $pending = Payment::find()
            ->joinWith('lease.unit.property')
            ->where(['{{%payments}}.status' => Payment::STATUS_PENDING]);
        if ($ownerId) {
            $pending->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        return $this->render('record-cash', [
            'model' => $payment,
            'pendingPayments' => $pending->all(),
        ]);
    }

    public function actionCollectMomo($id = null)
    {
        if ($id) {
            $payment = $this->findModel($id);
            if (Yii::$app->request->isPost) {
                Yii::$app->session->setFlash(
                    'info',
                    'MoMo push initiated (configure MTN/Airtel API keys in production). Ref: RF-' . $payment->id
                );
                return $this->redirect(['index']);
            }

            return $this->render('collect-momo', ['model' => $payment, 'pendingPayments' => []]);
        }

        $ownerId = LandlordScope::getOwnerId();
        $pending = Payment::find()
            ->joinWith('lease.unit.property')
            ->where(['in', '{{%payments}}.status', [Payment::STATUS_PENDING, Payment::STATUS_OVERDUE]]);
        if ($ownerId) {
            $pending->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        return $this->render('collect-momo', [
            'model' => new Payment(),
            'pendingPayments' => $pending->orderBy(['due_date' => SORT_ASC])->all(),
        ]);
    }

    public function actionArrears()
    {
        $ownerId = LandlordScope::getOwnerId();
        $query = Payment::find()
            ->joinWith(['tenant.user', 'lease.unit.property'])
            ->where(['in', '{{%payments}}.status', [Payment::STATUS_PENDING, Payment::STATUS_OVERDUE]])
            ->andWhere(['<', '{{%payments}}.due_date', date('Y-m-d')]);

        if ($ownerId) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        return $this->render('arrears', ['payments' => $query->orderBy(['due_date' => SORT_ASC])->all()]);
    }

    protected function findModel($id)
    {
        $model = Payment::find()
            ->joinWith(['lease.unit.property', 'tenant.user'])
            ->where(['{{%payments}}.id' => $id])
            ->one();
        if (!$model) {
            throw new NotFoundHttpException('Payment not found.');
        }
        return $model;
    }
}
