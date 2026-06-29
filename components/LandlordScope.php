<?php

namespace app\components;

use app\models\Property;
use app\models\PropertyManager;
use app\models\User;
use Yii;

class LandlordScope
{
    public static function getOwnerId()
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return null;
        }
        if ($user->isSuperAdmin()) {
            return null;
        }
        if ($user->isLandlord()) {
            return $user->id;
        }
        if ($user->isManager()) {
            return $user->getLandlordId();
        }
        return null;
    }

    public static function propertyQuery()
    {
        $query = Property::find();
        $ownerId = self::getOwnerId();
        if ($ownerId !== null) {
            $query->andWhere(['owner_id' => $ownerId]);
        }
        return $query;
    }

    public static function canAccessProperty($propertyId)
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return false;
        }
        if ($user->isSuperAdmin()) {
            return true;
        }
        $property = Property::findOne($propertyId);
        if (!$property) {
            return false;
        }
        if ($user->isLandlord() && $property->owner_id == $user->id) {
            return true;
        }
        if ($user->isManager()) {
            return PropertyManager::find()
                ->where(['property_id' => $propertyId, 'manager_id' => $user->id])
                ->exists();
        }
        return false;
    }

    public static function getAccessiblePropertyIds()
    {
        $user = Yii::$app->user->identity;
        if (!$user) {
            return [];
        }
        if ($user->isSuperAdmin()) {
            return Property::find()->select('id')->column();
        }
        if ($user->isLandlord()) {
            return Property::find()->where(['owner_id' => $user->id])->select('id')->column();
        }
        if ($user->isManager()) {
            return PropertyManager::find()
                ->where(['manager_id' => $user->id])
                ->select('property_id')
                ->column();
        }
        return [];
    }
}
