<?php

namespace app\modules\portal\controllers;

use app\components\LandlordScope;
use app\components\NotificationService;
use app\models\Lease;
use app\models\MaintenanceRequest;
use app\models\Tenant;
use Yii;
use yii\web\NotFoundHttpException;

class MaintenanceController extends BaseController
{
    public function actionIndex()
    {
        $tenant = $this->getTenant();
        $requests = MaintenanceRequest::find()
            ->where(['tenant_id' => $tenant->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->all();
        return $this->render('index', [
            'requests' => $requests,
            'createModel' => new MaintenanceRequest(),
        ]);
    }

    public function actionCreate()
    {
        $tenant = $this->getTenant();
        $lease = Lease::find()->where(['tenant_id' => $tenant->id, 'status' => Lease::STATUS_ACTIVE])->one();
        if (!$lease) {
            Yii::$app->session->setFlash('warning', 'No active lease found.');
            return $this->redirect(['index']);
        }

        $model = new MaintenanceRequest();
        $model->tenant_id = $tenant->id;
        $model->unit_id = $lease->unit_id;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                $ownerId = $lease->unit->property->owner_id ?? null;
                if ($ownerId) {
                    NotificationService::create($ownerId, 'maintenance_update', 'New Maintenance Request',
                        "Tenant {$tenant->name} submitted: {$model->title}");
                }
                Yii::$app->session->setFlash('success', 'Request submitted. Your landlord will be notified.');
                return $this->redirect(['index']);
            }

            $requests = MaintenanceRequest::find()
                ->where(['tenant_id' => $tenant->id])
                ->orderBy(['created_at' => SORT_DESC])
                ->all();

            return $this->render('index', [
                'requests' => $requests,
                'createModel' => $model,
                'openModal' => 'createMaintenanceModal',
            ]);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionView($id)
    {
        $tenant = $this->getTenant();
        $model = MaintenanceRequest::findOne(['id' => $id, 'tenant_id' => $tenant->id]);
        if (!$model) {
            throw new NotFoundHttpException('Request not found.');
        }
        return $this->render('view', ['model' => $model]);
    }

    protected function getTenant(): Tenant
    {
        $tenant = Tenant::findOne(['user_id' => Yii::$app->user->id]);
        if (!$tenant) {
            throw new NotFoundHttpException('Tenant profile not found.');
        }
        return $tenant;
    }
}
