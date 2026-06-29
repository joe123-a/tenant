<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\components\NotificationService;
use app\models\MaintenanceRequest;
use app\models\MaintenanceSearch;
use app\models\User;
use Yii;
use yii\web\NotFoundHttpException;

class MaintenanceController extends BaseController
{
    public function actionIndex()
    {
        $searchModel = new MaintenanceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionUpdateStatus($id)
    {
        $model = $this->findModel($id);
        $status = Yii::$app->request->post('status');
        $note = Yii::$app->request->post('note', '');

        if ($status && in_array($status, ['open', 'in_progress', 'resolved', 'closed'], true)) {
            $model->status = $status;
            if ($status === 'resolved') {
                $model->resolved_at = time();
            }
            if ($note) {
                $model->description = trim($model->description . "\n\n[Update] " . $note);
            }
            $model->save(false);

            if ($model->tenant && $model->tenant->user) {
                NotificationService::create($model->tenant->user_id, 'maintenance_update', 'Maintenance Update',
                    "Request #{$model->id} status: " . ucfirst(str_replace('_', ' ', $status)));
            }
            Yii::$app->session->setFlash('success', 'Status updated.');
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    protected function findModel($id)
    {
        $model = MaintenanceRequest::find()->joinWith('unit.property')->where(['{{%maintenance_requests}}.id' => $id])->one();
        if (!$model) {
            throw new NotFoundHttpException('Request not found.');
        }
        return $model;
    }
}
