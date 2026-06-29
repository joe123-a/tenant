<?php

namespace app\modules\portal\controllers;

use app\models\Tenant;
use app\models\User;
use Yii;
use yii\base\Model;
use yii\web\NotFoundHttpException;

class ProfileController extends BaseController
{
    public function actionIndex()
    {
        $user = Yii::$app->user->identity;
        $tenant = Tenant::findOne(['user_id' => $user->id]);
        if (!$tenant) {
            throw new NotFoundHttpException('Tenant profile not found.');
        }

        if ($user->load(Yii::$app->request->post('User', [])) && $tenant->load(Yii::$app->request->post('Tenant', []))) {
            if ($user->phone) {
                $user->phone = User::normalizePhone($user->phone);
            }
            if ($user->save() && $tenant->save()) {
                Yii::$app->session->setFlash('success', 'Profile updated.');
                return $this->refresh();
            }
        }

        return $this->render('index', ['user' => $user, 'tenant' => $tenant]);
    }

    public function actionPassword()
    {
        $user = Yii::$app->user->identity;
        $model = new class extends Model {
            public $current_password;
            public $new_password;
            public $confirm_password;
            public function rules() {
                return [
                    [['current_password', 'new_password', 'confirm_password'], 'required'],
                    ['confirm_password', 'compare', 'compareAttribute' => 'new_password'],
                    ['new_password', 'string', 'min' => 6],
                ];
            }
        };

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if (!$user->validatePassword($model->current_password)) {
                $model->addError('current_password', 'Incorrect password.');
            } else {
                $user->setPassword($model->new_password);
                $user->save(false);
                Yii::$app->session->setFlash('success', 'Password changed.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('password', ['model' => $model]);
    }
}
