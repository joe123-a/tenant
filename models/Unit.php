<?php

namespace app\models;

/**
 * @property int $id
 * @property int $property_id
 * @property string $unit_number
 * @property int $floor
 * @property int $bedrooms
 * @property int $bathrooms
 * @property float $rent_amount
 * @property string $status
 */
class Unit extends BaseModel
{
    const STATUS_VACANT = 'vacant';
    const STATUS_OCCUPIED = 'occupied';
    const STATUS_MAINTENANCE = 'maintenance';

    public static function tableName()
    {
        return '{{%units}}';
    }

    public function rules()
    {
        return [
            [['property_id', 'unit_number', 'rent_amount'], 'required'],
            [['property_id', 'floor', 'bedrooms', 'bathrooms', 'created_at'], 'integer'],
            [['rent_amount'], 'number', 'min' => 0],
            [['unit_number'], 'string', 'max' => 20],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => array_keys(self::getStatuses())],
            [['description'], 'string'],
            [['floor'], 'default', 'value' => 0],
            [['bedrooms', 'bathrooms'], 'default', 'value' => 1],
            [['status'], 'default', 'value' => self::STATUS_VACANT],
            [['property_id'], 'exist', 'targetClass' => Property::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'property_id' => 'Property',
            'unit_number' => 'Unit Number',
            'floor' => 'Floor',
            'bedrooms' => 'Bedrooms',
            'bathrooms' => 'Bathrooms',
            'rent_amount' => 'Rent Amount (UGX)',
            'status' => 'Status',
            'description' => 'Description',
        ];
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_VACANT => 'Vacant',
            self::STATUS_OCCUPIED => 'Occupied',
            self::STATUS_MAINTENANCE => 'Maintenance',
        ];
    }

    public function getStatusBadgeClass()
    {
        return match ($this->status) {
            self::STATUS_VACANT => 'success',
            self::STATUS_OCCUPIED => 'primary',
            self::STATUS_MAINTENANCE => 'warning',
            default => 'secondary',
        };
    }

    public function getProperty()
    {
        return $this->hasOne(Property::class, ['id' => 'property_id']);
    }

    public function getLeases()
    {
        return $this->hasMany(Lease::class, ['unit_id' => 'id']);
    }

    public function getActiveLease()
    {
        return $this->hasOne(Lease::class, ['unit_id' => 'id'])
            ->andWhere(['status' => Lease::STATUS_ACTIVE]);
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        if ($this->property) {
            $this->property->updateTotalUnits();
        }
    }

    public function afterDelete()
    {
        parent::afterDelete();
        if ($this->property) {
            $this->property->updateTotalUnits();
        }
    }
}
