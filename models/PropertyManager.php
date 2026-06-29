<?php

namespace app\models;

use yii\db\ActiveRecord;

class PropertyManager extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%property_managers}}';
    }

    public function rules()
    {
        return [
            [['property_id', 'manager_id'], 'required'],
            [['property_id', 'manager_id', 'created_at'], 'integer'],
            [['property_id'], 'exist', 'targetClass' => Property::class, 'targetAttribute' => 'id'],
            [['manager_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function getProperty()
    {
        return $this->hasOne(Property::class, ['id' => 'property_id']);
    }

    public function getManager()
    {
        return $this->hasOne(User::class, ['id' => 'manager_id']);
    }
}
