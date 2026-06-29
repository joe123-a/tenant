<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\models\Lease;
use app\models\Tenant;
use app\models\TenantForm;
use app\models\TenantSearch;
use Yii;
use yii\web\NotFoundHttpException;

class TenantController extends BaseController
{
    public function actionIndex()
    {
        $searchModel = new TenantSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $ownerId = LandlordScope::getOwnerId();
        $activeLeaseQuery = Lease::find()
            ->joinWith('unit.property')
            ->where(['{{%leases}}.status' => Lease::STATUS_ACTIVE]);
        if ($ownerId !== null) {
            $activeLeaseQuery->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'createModel' => new TenantForm(),
            'stats' => [
                'total' => (int) $dataProvider->totalCount,
                'active_leases' => (int) $activeLeaseQuery->count(),
            ],
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $form = new TenantForm();

        if ($form->load(Yii::$app->request->post())) {
            if ($tenant = $form->save()) {
                Yii::$app->session->setFlash('success', 'Tenant registered. Login credentials sent via SMS.');
                return $this->redirect(['view', 'id' => $tenant->id]);
            }

            $searchModel = new TenantSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            $ownerId = LandlordScope::getOwnerId();
            $activeLeaseQuery = Lease::find()
                ->joinWith('unit.property')
                ->where(['{{%leases}}.status' => Lease::STATUS_ACTIVE]);
            if ($ownerId !== null) {
                $activeLeaseQuery->andWhere(['{{%properties}}.owner_id' => $ownerId]);
            }

            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'createModel' => $form,
                'openModal' => 'createTenantModal',
                'stats' => [
                    'total' => (int) $dataProvider->totalCount,
                    'active_leases' => (int) $activeLeaseQuery->count(),
                ],
            ]);
        }

        return $this->render('create', ['model' => $form]);
    }

    protected function findModel($id)
    {
        $model = Tenant::find()->joinWith(['user', 'leases.unit.property'])->where(['{{%tenants}}.id' => $id])->one();
        if (!$model) {
            throw new NotFoundHttpException('Tenant not found.');
        }
        return $model;
    }
}
