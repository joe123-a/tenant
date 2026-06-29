<?php

namespace app\modules\portal\controllers;

use app\models\Payment;
use app\models\Tenant;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\NotFoundHttpException;

class PaymentController extends BaseController
{
    public function actionIndex()
    {
        $tenant = $this->getTenant();
        $dataProvider = new ActiveDataProvider([
            'query' => Payment::find()->where(['tenant_id' => $tenant->id])->orderBy(['due_date' => SORT_DESC]),
            'pagination' => ['pageSize' => 15],
        ]);
        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionPay()
    {
        $tenant = $this->getTenant();
        $payment = Payment::find()
            ->where(['tenant_id' => $tenant->id])
            ->andWhere(['in', 'status', [Payment::STATUS_PENDING, Payment::STATUS_OVERDUE]])
            ->orderBy(['due_date' => SORT_ASC])
            ->one();

        if (Yii::$app->request->isPost && $payment) {
            $method = Yii::$app->request->post('method', 'momo_mtn');
            $payment->method = $method;
            $payment->transaction_ref = 'MOMO-PENDING-' . time();
            $payment->save(false);
            Yii::$app->session->setFlash('info', 'Payment request sent. You will receive a prompt on your phone.');
            return $this->redirect(['index']);
        }

        return $this->render('pay', ['payment' => $payment, 'tenant' => $tenant]);
    }

    protected function getTenant(): Tenant
    {
        $tenant = Tenant::findOne(['user_id' => Yii::$app->user->id]);
        if (!$tenant) {
            throw new NotFoundHttpException('Tenant profile not found.');
        }
        return $tenant;
    }
}
