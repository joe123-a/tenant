<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class UnitSearch extends Unit
{
    public function rules()
    {
        return [
            [['id', 'property_id', 'floor', 'bedrooms', 'bathrooms'], 'integer'],
            [['unit_number', 'status'], 'safe'],
            [['rent_amount'], 'number'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $propertyId = null, $ownerId = null)
    {
        $query = Unit::find()->joinWith('property');

        if ($propertyId !== null) {
            $query->andWhere(['{{%units}}.property_id' => $propertyId]);
        }

        if ($ownerId !== null) {
            $query->andWhere(['{{%properties}}.owner_id' => $ownerId]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['unit_number' => SORT_ASC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            '{{%units}}.id' => $this->id,
            '{{%units}}.property_id' => $this->property_id,
            '{{%units}}.status' => $this->status,
            '{{%units}}.floor' => $this->floor,
            '{{%units}}.bedrooms' => $this->bedrooms,
            '{{%units}}.bathrooms' => $this->bathrooms,
            '{{%units}}.rent_amount' => $this->rent_amount,
        ]);

        $query->andFilterWhere(['ilike', '{{%units}}.unit_number', $this->unit_number]);

        return $dataProvider;
    }
}
