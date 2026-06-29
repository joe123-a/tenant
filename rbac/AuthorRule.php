<?php

namespace app\rbac;

use app\models\PropertyManager;
use yii\rbac\Rule;

class AuthorRule extends Rule
{
    public $name = 'isPropertyManager';

    public function execute($user, $item, $params)
    {
        if (empty($params['property_id'])) {
            return false;
        }
        return PropertyManager::find()
            ->where(['manager_id' => $user, 'property_id' => $params['property_id']])
            ->exists();
    }
}
