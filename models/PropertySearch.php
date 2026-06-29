<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class PropertySearch extends Property
{
    public function rules()
    {
        return [
            [['id', 'owner_id', 'total_units', 'status'], 'integer'],
            [['name', 'address', 'city'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $ownerId = null)
    {
        $query = Property::find()->with('units');

        if ($ownerId !== null) {
            $query->andWhere(['owner_id' => $ownerId]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'owner_id' => $this->owner_id,
            'status' => $this->status,
            'total_units' => $this->total_units,
        ]);

        $query->andFilterWhere(['ilike', 'name', $this->name])
            ->andFilterWhere(['ilike', 'address', $this->address])
            ->andFilterWhere(['ilike', 'city', $this->city]);

        return $dataProvider;
    }
}
