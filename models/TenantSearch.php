<?php

namespace app\models;

use app\components\LandlordScope;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class TenantSearch extends Model
{
    public $name;
    public $phone;

    public function rules()
    {
        return [[['name', 'phone'], 'safe']];
    }

    public function search($params)
    {
        $ownerId = LandlordScope::getOwnerId();
        $query = Tenant::find()->joinWith(['user', 'leases.unit.property']);

        if ($ownerId !== null) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        $query->groupBy(['{{%tenants}}.id', '{{%users}}.id']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        $this->load($params);
        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['ilike', '{{%users}}.name', $this->name])
            ->andFilterWhere(['ilike', '{{%users}}.phone', $this->phone]);

        return $dataProvider;
    }
}
