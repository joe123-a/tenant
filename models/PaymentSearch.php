<?php

namespace app\models;

use app\components\LandlordScope;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class PaymentSearch extends Payment
{
    public function rules()
    {
        return [
            [['status', 'month_for', 'method'], 'safe'],
            [['amount'], 'number'],
        ];
    }

    public function search($params)
    {
        $ownerId = LandlordScope::getOwnerId();
        $query = Payment::find()
            ->joinWith(['tenant.user', 'lease.unit.property']);

        if ($ownerId !== null) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['due_date' => SORT_DESC]],
            'pagination' => ['pageSize' => 25],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            '{{%payments}}.status' => $this->status,
            '{{%payments}}.month_for' => $this->month_for,
            '{{%payments}}.method' => $this->method,
        ]);

        return $dataProvider;
    }
}
