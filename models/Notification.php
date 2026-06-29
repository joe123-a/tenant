<?php

namespace app\models;

use yii\db\ActiveRecord;

class Notification extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%notifications}}';
    }

    public function rules()
    {
        return [
            [['user_id'], 'required'],
            [['user_id', 'created_at'], 'integer'],
            [['message'], 'string'],
            [['type'], 'string', 'max' => 50],
            [['title'], 'string', 'max' => 200],
            [['is_read'], 'boolean'],
            [['is_read'], 'default', 'value' => false],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
