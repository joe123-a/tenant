<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\models\Property;
use app\models\PropertySearch;
use app\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;

class PropertyController extends BaseController
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['access']['rules'][] = [
            'allow' => true,
            'actions' => ['index', 'view'],
            'roles' => ['@'],
        ];
        $behaviors['access']['rules'][] = [
            'allow' => true,
            'actions' => ['create'],
            'roles' => ['createProperty'],
        ];
        $behaviors['access']['rules'][] = [
            'allow' => true,
            'actions' => ['update'],
            'roles' => ['updateProperty'],
        ];
        $behaviors['access']['rules'][] = [
            'allow' => true,
            'actions' => ['delete'],
            'roles' => ['deleteProperty'],
        ];
        return $behaviors;
    }

    public function actionIndex()
    {
        $searchModel = new PropertySearch();
        $ownerId = Yii::$app->user->identity->isSuperAdmin() ? null : LandlordScope::getOwnerId();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $ownerId);

        $user = Yii::$app->user->identity;
        $createModel = new Property();
        if (!$user->isSuperAdmin()) {
            $createModel->owner_id = $user->id;
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'createModel' => $createModel,
        ]);
    }

    public function actionView($id)
    {
        $model = $this->findModel($id);
        return $this->render('view', ['model' => $model]);
    }

    public function actionCreate()
    {
        $model = new Property();
        $user = Yii::$app->user->identity;

        if ($model->load(Yii::$app->request->post())) {
            if (!$user->isSuperAdmin()) {
                $model->owner_id = $user->id;
            }
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Property created successfully.');
                return $this->redirect(['view', 'id' => $model->id]);
            }

            return $this->renderIndexWithModal($model);
        }

        if (!$user->isSuperAdmin()) {
            $model->owner_id = $user->id;
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Property updated successfully.');
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $model->delete();
        Yii::$app->session->setFlash('success', 'Property deleted.');
        return $this->redirect(['index']);
    }

    protected function renderIndexWithModal(Property $createModel)
    {
        $searchModel = new PropertySearch();
        $ownerId = Yii::$app->user->identity->isSuperAdmin() ? null : LandlordScope::getOwnerId();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $ownerId);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'createModel' => $createModel,
            'openModal' => 'createPropertyModal',
        ]);
    }

    protected function findModel($id)
    {
        if (!LandlordScope::canAccessProperty($id) && !Yii::$app->user->identity->isSuperAdmin()) {
            throw new NotFoundHttpException('Property not found.');
        }
        $model = Property::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Property not found.');
        }
        return $model;
    }
}
