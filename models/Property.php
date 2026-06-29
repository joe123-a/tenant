<?php

namespace app\models;

/**
 * @property int $id
 * @property int $owner_id
 * @property string $name
 * @property string $address
 * @property string $city
 * @property int $total_units
 * @property string|null $description
 * @property int $status
 */
class Property extends BaseModel
{
    public static function tableName()
    {
        return '{{%properties}}';
    }

    public function rules()
    {
        return [
            [['owner_id', 'name', 'address'], 'required'],
            [['owner_id', 'total_units', 'status', 'created_at', 'updated_at'], 'integer'],
            [['address', 'description'], 'string'],
            [['name'], 'string', 'max' => 200],
            [['city'], 'string', 'max' => 100],
            [['city'], 'default', 'value' => 'Kampala'],
            [['total_units'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => 1],
            [['owner_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'owner_id' => 'Owner',
            'name' => 'Property Name',
            'address' => 'Address',
            'city' => 'City',
            'total_units' => 'Total Units',
            'description' => 'Description',
            'status' => 'Status',
        ];
    }

    public function getOwner()
    {
        return $this->hasOne(User::class, ['id' => 'owner_id']);
    }

    public function getUnits()
    {
        return $this->hasMany(Unit::class, ['property_id' => 'id']);
    }

    public function getManagers()
    {
        return $this->hasMany(User::class, ['id' => 'manager_id'])
            ->viaTable('{{%property_managers}}', ['property_id' => 'id']);
    }

    public function getOccupiedCount()
    {
        return (int) Unit::find()->where(['property_id' => $this->id, 'status' => Unit::STATUS_OCCUPIED])->count();
    }

    public function getVacantCount()
    {
        return (int) Unit::find()->where(['property_id' => $this->id, 'status' => Unit::STATUS_VACANT])->count();
    }

    public function getOccupancyRate()
    {
        $total = (int) Unit::find()->where(['property_id' => $this->id])->count();
        if ($total === 0) {
            return 0;
        }
        return round(($this->getOccupiedCount() / $total) * 100, 1);
    }

    public function updateTotalUnits()
    {
        $this->total_units = (int) Unit::find()->where(['property_id' => $this->id])->count();
        $this->save(false, ['total_units', 'updated_at']);
    }
}
