<?php

namespace app\modules\admin\controllers;

use app\components\SubscriptionService;
use app\models\LandlordSubscription;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;

class SubscriptionController extends BaseController
{
    public function actionIndex()
    {
        if (!Yii::$app->user->can('manageSubscriptions')) {
            return $this->redirect(['my-plan']);
        }
        $dataProvider = new ActiveDataProvider([
            'query' => LandlordSubscription::find()->joinWith('landlord')->orderBy(['id' => SORT_DESC]),
        ]);
        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionDashboard()
    {
        $active = LandlordSubscription::find()->where(['status' => 'active'])->count();
        $mrr = LandlordSubscription::find()->where(['status' => 'active'])->sum('price_ugx') ?: 0;
        $landlords = User::find()->where(['role' => User::ROLE_LANDLORD])->count();
        return $this->render('dashboard', compact('active', 'mrr', 'landlords'));
    }

    public function actionMyPlan()
    {
        $user = Yii::$app->user->identity;
        $sub = SubscriptionService::getCurrentPlan($user->id);
        $plans = Yii::$app->params['subscriptionPlans'] ?? [];
        return $this->render('my-plan', ['subscription' => $sub, 'plans' => $plans]);
    }

    public function actionExtend($id)
    {
        $sub = LandlordSubscription::findOne($id);
        if ($sub) {
            $end = $sub->end_date ? strtotime($sub->end_date) : time();
            $sub->end_date = date('Y-m-d', strtotime('+1 month', $end));
            $sub->save(false);
            Yii::$app->session->setFlash('success', 'Subscription extended by 1 month.');
        }
        return $this->redirect(['index']);
    }
}
