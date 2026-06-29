<?php

namespace app\models;

use yii\db\ActiveRecord;

class SmsLog extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%sms_log}}';
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
