<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\models\Property;
use app\models\PropertyManager;
use app\models\User;
use Yii;

class ManagerController extends BaseController
{
    public function actionIndex()
    {
        $createModel = new User();
        $createModel->role = User::ROLE_MANAGER;

        return $this->render('index', array_merge($this->getIndexData(), [
            'createModel' => $createModel,
        ]));
    }

    public function actionCreate()
    {
        $user = new User();
        $user->role = User::ROLE_MANAGER;

        if ($user->load(Yii::$app->request->post())) {
            $user->phone = User::normalizePhone($user->phone);
            $password = Yii::$app->request->post('password', 'manager123');
            $user->setPassword($password);
            $user->generateAuthKey();
            if ($user->save()) {
                $auth = Yii::$app->authManager;
                $role = $auth->getRole('manager');
                if ($role) {
                    $auth->assign($role, $user->id);
                }
                Yii::$app->session->setFlash('success', 'Manager created.');
                return $this->redirect(['index']);
            }

            return $this->render('index', array_merge($this->getIndexData(), [
                'createModel' => $user,
                'defaultPassword' => $password,
                'openModal' => 'createManagerModal',
            ]));
        }

        return $this->render('create', ['model' => $user]);
    }

    protected function getIndexData(): array
    {
        $landlordId = LandlordScope::getOwnerId() ?: Yii::$app->user->id;

        return [
            'managers' => User::find()->where(['role' => User::ROLE_MANAGER])->all(),
            'assignments' => PropertyManager::find()->joinWith('property')->where(['{{%properties}}.owner_id' => $landlordId])->all(),
            'properties' => Property::find()->where(['owner_id' => $landlordId])->all(),
        ];
    }

    public function actionAssign()
    {
        $propertyId = (int)Yii::$app->request->post('property_id');
        $managerId = (int)Yii::$app->request->post('manager_id');

        if ($propertyId && $managerId) {
            $exists = PropertyManager::find()->where(['property_id' => $propertyId, 'manager_id' => $managerId])->exists();
            if (!$exists) {
                $pm = new PropertyManager();
                $pm->property_id = $propertyId;
                $pm->manager_id = $managerId;
                $pm->created_at = time();
                $pm->save(false);
            }
            Yii::$app->session->setFlash('success', 'Manager assigned to property.');
        }
        return $this->redirect(['index']);
    }
}
