<?php

namespace app\modules\admin\controllers;

use app\models\User;
use Yii;
use yii\base\Model;

class SettingsController extends BaseController
{
    public function actionProfile()
    {
        $user = Yii::$app->user->identity;

        if ($user->load(Yii::$app->request->post()) && $user->save()) {
            Yii::$app->session->setFlash('success', 'Profile updated.');
            return $this->refresh();
        }

        return $this->render('profile', ['model' => $user]);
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
                $model->addError('current_password', 'Current password is incorrect.');
            } else {
                $user->setPassword($model->new_password);
                $user->save(false);
                Yii::$app->session->setFlash('success', 'Password changed.');
                return $this->redirect(['profile']);
            }
        }

        return $this->render('password', ['model' => $model]);
    }
}
