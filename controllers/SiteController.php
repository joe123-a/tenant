<?php

namespace app\controllers;

use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout'],
                'rules' => [
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if ($action->id === 'error') {
            $path = Yii::$app->request->url;
            if (str_contains($path, '/admin/')) {
                $this->layout = '@app/modules/admin/views/layouts/main';
            } elseif (str_contains($path, '/portal/')) {
                $this->layout = '@app/modules/portal/views/layouts/main';
            } elseif (!Yii::$app->user->isGuest) {
                $role = Yii::$app->user->identity->role ?? null;
                if (in_array($role, [User::ROLE_SUPERADMIN, User::ROLE_LANDLORD, User::ROLE_MANAGER], true)) {
                    $this->layout = '@app/modules/admin/views/layouts/main';
                } elseif ($role === User::ROLE_TENANT) {
                    $this->layout = '@app/modules/portal/views/layouts/main';
                }
            }
        }

        return true;
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Marketing landing page (guests) or redirect to app (signed in).
     *
     * @return string|Response
     */
    public function actionIndex()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect($this->getAppHomeUrl(Yii::$app->user->identity));
        }

        $this->layout = 'landing';
        return $this->render('index');
    }

    protected function getAppHomeUrl(User $user): array
    {
        return match ($user->role) {
            User::ROLE_SUPERADMIN,
            User::ROLE_LANDLORD,
            User::ROLE_MANAGER => ['/admin/dashboard/index'],
            User::ROLE_TENANT => ['/portal/dashboard/index'],
            default => ['/auth/login'],
        };
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout()
    {
        return $this->render('about');
    }
}
