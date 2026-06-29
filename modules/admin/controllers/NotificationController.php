<?php

namespace app\modules\admin\controllers;

use app\components\NotificationService;
use app\models\Notification;
use app\models\SmsLog;
use Yii;
use yii\data\ActiveDataProvider;
use yii\web\Response;

class NotificationController extends BaseController
{
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Notification::find()
                ->where(['user_id' => Yii::$app->user->id])
                ->orderBy(['created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 20],
        ]);
        return $this->render('index', ['dataProvider' => $dataProvider]);
    }

    public function actionSmsLog()
    {
        if (!Yii::$app->user->can('manageSystem')) {
            $this->denyAccess();
        }
        $dataProvider = new ActiveDataProvider([
            'query' => SmsLog::find()->orderBy(['created_at' => SORT_DESC]),
            'pagination' => ['pageSize' => 30],
        ]);
        return $this->render('sms-log', ['dataProvider' => $dataProvider]);
    }

    public function actionList()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        $items = NotificationService::getUnread(Yii::$app->user->id);
        return [
            'count' => NotificationService::getUnreadCount(Yii::$app->user->id),
            'items' => array_map(fn($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'time' => Yii::$app->formatter->asRelativeTime($n->created_at),
            ], $items),
        ];
    }

    public function actionMarkRead($id)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        NotificationService::markRead((int)$id, Yii::$app->user->id);
        return ['count' => NotificationService::getUnreadCount(Yii::$app->user->id)];
    }
}
