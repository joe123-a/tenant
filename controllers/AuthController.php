<?php

namespace app\controllers;

use app\models\LoginForm;
use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;

class AuthController extends Controller
{
    public $layout = 'auth';

    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    ['actions' => ['logout'], 'allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['logout' => ['post']],
            ],
        ];
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect($this->getHomeUrl(Yii::$app->user->identity));
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            $user = Yii::$app->user->identity;
            $auth = Yii::$app->authManager;
            if (!$auth->getAssignment($user->role, $user->id)) {
                $role = $auth->getRole($user->role);
                if ($role) {
                    $auth->assign($role, $user->id);
                }
            }
            return $this->redirect($this->getHomeUrl($user));
        }

        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->redirect(['/auth/login']);
    }

    protected function getHomeUrl(User $user)
    {
        return match ($user->role) {
            User::ROLE_SUPERADMIN,
            User::ROLE_LANDLORD,
            User::ROLE_MANAGER => ['/admin/dashboard/index'],
            User::ROLE_TENANT => ['/portal/dashboard/index'],
            default => ['/auth/login'],
        };
    }
}
