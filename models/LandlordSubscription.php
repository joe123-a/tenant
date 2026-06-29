<?php

namespace app\models;

use yii\db\ActiveRecord;

class LandlordSubscription extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%landlord_subscriptions}}';
    }

    public function rules()
    {
        return [
            [['landlord_id', 'price_ugx', 'start_date'], 'required'],
            [['landlord_id', 'price_ugx', 'max_units', 'created_at'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['plan', 'status'], 'string', 'max' => 20],
            [['plan'], 'in', 'range' => ['basic', 'standard', 'pro', 'agency']],
            [['plan'], 'default', 'value' => 'basic'],
            [['max_units'], 'default', 'value' => 5],
            [['status'], 'default', 'value' => 'active'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'landlord_id' => 'Landlord',
            'plan' => 'Plan',
            'price_ugx' => 'Price (UGX)',
            'max_units' => 'Max Units',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'status' => 'Status',
        ];
    }

    public function getLandlord()
    {
        return $this->hasOne(User::class, ['id' => 'landlord_id']);
    }

    public function isActive()
    {
        if ($this->status !== 'active') {
            return false;
        }
        if ($this->end_date === null) {
            return true;
        }
        return strtotime($this->end_date) >= strtotime(date('Y-m-d'));
    }
}
