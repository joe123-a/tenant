<?php

namespace app\modules\admin\controllers;

use app\models\AuditLog;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;

class SecurityController extends BaseController
{
    public function behaviors()
    {
        $b = parent::behaviors();
        $b['access']['rules'][] = ['allow' => true, 'roles' => ['manageSystem']];
        return $b;
    }

    public function actionAuditLog()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => AuditLog::find()->joinWith('user')->orderBy(['created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 50],
        ]);
        return $this->render('audit-log', ['dataProvider' => $dataProvider]);
    }

    public function actionLoginHistory()
    {
        return $this->render('placeholder', ['title' => 'Login History', 'message' => 'Login events will appear here when audit logging is enabled on auth.']);
    }

    public function actionFailedLogins()
    {
        return $this->render('placeholder', ['title' => 'Failed Logins', 'message' => 'Rate limiting alerts will appear here.']);
    }
}
