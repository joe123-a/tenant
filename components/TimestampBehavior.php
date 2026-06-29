<?php

namespace app\components;

use yii\behaviors\TimestampBehavior as BaseTimestampBehavior;

class TimestampBehavior extends BaseTimestampBehavior
{
    public function init()
    {
        parent::init();
        $this->value = static function () {
            return time();
        };
    }
}
