<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\models\Property;
use app\models\Unit;
use app\models\UnitSearch;
use Yii;
use yii\web\NotFoundHttpException;

class UnitController extends BaseController
{
    public function actionIndex($property_id = null)
    {
        $searchModel = new UnitSearch();
        $ownerId = Yii::$app->user->identity->isSuperAdmin() ? null : LandlordScope::getOwnerId();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $property_id, $ownerId);

        $property = $property_id ? Property::findOne($property_id) : null;

        $createModel = new Unit();
        $stats = null;
        if ($property) {
            $createModel->property_id = $property->id;
            $total = (int) Unit::find()->where(['property_id' => $property->id])->count();
            $stats = [
                'total' => $total,
                'occupied' => $property->getOccupiedCount(),
                'vacant' => $property->getVacantCount(),
                'maintenance' => (int) Unit::find()->where([
                    'property_id' => $property->id,
                    'status' => Unit::STATUS_MAINTENANCE,
                ])->count(),
                'occupancy' => $property->getOccupancyRate(),
                'monthly_rent' => (float) Unit::find()->where(['property_id' => $property->id])->sum('rent_amount'),
            ];
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'property' => $property,
            'createModel' => $createModel,
            'stats' => $stats,
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate($property_id)
    {
        if (!LandlordScope::canAccessProperty($property_id) && !Yii::$app->user->identity->isSuperAdmin()) {
            throw new NotFoundHttpException('Property not found.');
        }

        $property = Property::findOne($property_id);
        if (!$property) {
            throw new NotFoundHttpException('Property not found.');
        }

        $model = new Unit();
        $model->property_id = $property_id;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Unit created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            $searchModel = new UnitSearch();
            $ownerId = Yii::$app->user->identity->isSuperAdmin() ? null : LandlordScope::getOwnerId();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $property_id, $ownerId);

            $total = (int) Unit::find()->where(['property_id' => $property->id])->count();
            $stats = [
                'total' => $total,
                'occupied' => $property->getOccupiedCount(),
                'vacant' => $property->getVacantCount(),
                'maintenance' => (int) Unit::find()->where([
                    'property_id' => $property->id,
                    'status' => Unit::STATUS_MAINTENANCE,
                ])->count(),
                'occupancy' => $property->getOccupancyRate(),
                'monthly_rent' => (float) Unit::find()->where(['property_id' => $property->id])->sum('rent_amount'),
            ];

            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
                'property' => $property,
                'createModel' => $model,
                'stats' => $stats,
                'openModal' => 'createUnitModal',
            ]);
        }

        return $this->render('create', ['model' => $model, 'property' => $property]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Unit updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model, 'property' => $model->property]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $propertyId = $model->property_id;
        $model->delete();
        Yii::$app->session->setFlash('success', 'Unit deleted.');
        return $this->redirect(['index', 'property_id' => $propertyId]);
    }

    protected function findModel($id)
    {
        $model = Unit::find()->joinWith('property')->where(['{{%units}}.id' => $id])->one();
        if ($model === null) {
            throw new NotFoundHttpException('Unit not found.');
        }
        if (!LandlordScope::canAccessProperty($model->property_id) && !Yii::$app->user->identity->isSuperAdmin()) {
            throw new NotFoundHttpException('Unit not found.');
        }
        return $model;
    }
}
