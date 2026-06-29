<?php

namespace app\models;

use app\components\LandlordScope;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class MaintenanceSearch extends MaintenanceRequest
{
    public function rules()
    {
        return [[['status', 'priority', 'title'], 'safe']];
    }

    public function search($params)
    {
        $ownerId = LandlordScope::getOwnerId();
        $query = MaintenanceRequest::find()
            ->joinWith(['tenant.user', 'unit.property']);

        if ($ownerId !== null) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            '{{%maintenance_requests}}.status' => $this->status,
            '{{%maintenance_requests}}.priority' => $this->priority,
        ]);
        $query->andFilterWhere(['ilike', '{{%maintenance_requests}}.title', $this->title]);

        return $dataProvider;
    }
}
