<?php

namespace app\models;

use app\components\TimestampBehavior;
use yii\db\ActiveRecord;

class BaseModel extends ActiveRecord
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        if ($this->hasAttribute('created_at')) {
            $behaviors['timestamp'] = [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => $this->hasAttribute('updated_at') ? 'updated_at' : false,
            ];
        }
        return $behaviors;
    }
}
