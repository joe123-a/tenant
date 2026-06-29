<?php

namespace app\modules\admin\controllers;

use app\models\LandlordSubscription;
use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;

class LandlordController extends BaseController
{
    public function behaviors()
    {
        $b = parent::behaviors();
        $b['access']['rules'][] = ['allow' => true, 'roles' => ['manageLandlords']];
        return $b;
    }

    public function actionIndex()
    {
        $createModel = new User();
        $createModel->role = User::ROLE_LANDLORD;

        return $this->render('index', [
            'dataProvider' => $this->getDataProvider(),
            'createModel' => $createModel,
        ]);
    }

    public function actionCreate()
    {
        $user = new User();
        $user->role = User::ROLE_LANDLORD;

        if ($user->load(Yii::$app->request->post())) {
            $user->phone = User::normalizePhone($user->phone);
            $password = Yii::$app->request->post('password', 'landlord123');
            $user->setPassword($password);
            $user->generateAuthKey();
            if ($user->save()) {
                $auth = Yii::$app->authManager;
                $auth->assign($auth->getRole('landlord'), $user->id);

                $sub = new LandlordSubscription();
                $sub->landlord_id = $user->id;
                $sub->plan = 'basic';
                $sub->price_ugx = 50000;
                $sub->max_units = 5;
                $sub->start_date = date('Y-m-d');
                $sub->status = 'active';
                $sub->created_at = time();
                $sub->save(false);

                Yii::$app->session->setFlash('success', 'Landlord created.');
                return $this->redirect(['index']);
            }

            return $this->render('index', [
                'dataProvider' => $this->getDataProvider(),
                'createModel' => $user,
                'defaultPassword' => $password,
                'openModal' => 'createLandlordModal',
            ]);
        }

        return $this->render('create', ['model' => $user]);
    }

    protected function getDataProvider(): ActiveDataProvider
    {
        return new ActiveDataProvider([
            'query' => User::find()->where(['role' => User::ROLE_LANDLORD]),
        ]);
    }
}
