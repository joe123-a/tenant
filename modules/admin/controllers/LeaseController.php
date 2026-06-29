<?php

namespace app\modules\admin\controllers;

use app\components\LandlordScope;
use app\models\Lease;
use app\models\LeaseForm;
use app\models\Tenant;
use app\models\Unit;
use Yii;
use yii\web\NotFoundHttpException;

class LeaseController extends BaseController
{
    public function actionIndex()
    {
        $ownerId = LandlordScope::getOwnerId();
        $query = Lease::find()->joinWith(['tenant.user', 'unit.property'])->orderBy(['id' => SORT_DESC]);
        if ($ownerId !== null) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        $leases = $query->all();

        return $this->render('index', array_merge(
            $this->getLeaseFormData(),
            $this->buildLeaseIndexPayload($leases, new LeaseForm())
        ));
    }

    protected function buildLeaseIndexPayload(array $leases, LeaseForm $createModel): array
    {
        $active = array_filter($leases, fn($l) => $l->status === Lease::STATUS_ACTIVE);
        $monthlyRent = array_sum(array_map(fn($l) => $l->monthly_rent, $active));
        $expiring = count(array_filter($active, function ($l) {
            return $l->end_date && $l->end_date <= date('Y-m-d', strtotime('+30 days')) && $l->end_date >= date('Y-m-d');
        }));

        return [
            'leases' => $leases,
            'createModel' => $createModel,
            'stats' => [
                'total' => count($leases),
                'active' => count($active),
                'terminated' => count($leases) - count($active),
                'monthly_rent' => $monthlyRent,
                'expiring' => $expiring,
            ],
        ];
    }

    protected function getLeaseFormData(): array
    {
        $ownerId = LandlordScope::getOwnerId();

        $units = Unit::find()->joinWith('property')
            ->where(['{{%units}}.status' => Unit::STATUS_VACANT]);
        if ($ownerId !== null) {
            $units->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        return [
            'units' => $units->all(),
            'tenants' => Tenant::find()->joinWith('user')->orderBy(['{{%users}}.name' => SORT_ASC])->all(),
        ];
    }

    public function actionCreate()
    {
        $form = new LeaseForm();
        $formData = $this->getLeaseFormData();

        if ($form->load(Yii::$app->request->post())) {
            if (!$form->monthly_rent && $form->unit_id) {
                $u = Unit::findOne($form->unit_id);
                $form->monthly_rent = $u ? $u->rent_amount : null;
            }
            if ($lease = $form->save()) {
                Yii::$app->session->setFlash('success', 'Lease created successfully.');
                return $this->redirect(['index']);
            }

            $ownerId = LandlordScope::getOwnerId();
            $query = Lease::find()->joinWith(['tenant.user', 'unit.property'])->orderBy(['id' => SORT_DESC]);
            if ($ownerId !== null) {
                $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
            }

            return $this->render('index', array_merge(
                $formData,
                $this->buildLeaseIndexPayload($query->all(), $form),
                ['openModal' => 'createLeaseModal']
            ));
        }

        return $this->render('create', array_merge($formData, ['model' => $form]));
    }

    public function actionTerminate($id)
    {
        $lease = $this->findModel($id);
        $reason = Yii::$app->request->post('reason', '');

        $lease->status = Lease::STATUS_TERMINATED;
        $lease->notes = trim($lease->notes . "\nTerminated: " . $reason);
        $lease->save(false);

        if ($lease->unit) {
            $lease->unit->status = Unit::STATUS_VACANT;
            $lease->unit->save(false);
        }

        Yii::$app->session->setFlash('success', 'Lease terminated.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        $lease = Lease::find()->joinWith('unit.property')->where(['{{%leases}}.id' => $id])->one();
        if (!$lease) {
            throw new NotFoundHttpException('Lease not found.');
        }
        return $lease;
    }
}
