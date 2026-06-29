<?php

namespace app\models;

/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $national_id
 * @property string|null $emergency_contact_name
 * @property string|null $emergency_contact_phone
 */
class Tenant extends BaseModel
{
    public static function tableName()
    {
        return '{{%tenants}}';
    }

    public function rules()
    {
        return [
            [['user_id', 'created_at'], 'integer'],
            [['national_id'], 'string', 'max' => 30],
            [['emergency_contact_name'], 'string', 'max' => 150],
            [['emergency_contact_phone'], 'string', 'max' => 20],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User Account',
            'national_id' => 'National ID',
            'emergency_contact_name' => 'Emergency Contact Name',
            'emergency_contact_phone' => 'Emergency Contact Phone',
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getLeases()
    {
        return $this->hasMany(Lease::class, ['tenant_id' => 'id']);
    }

    public function getActiveLease()
    {
        return $this->hasOne(Lease::class, ['tenant_id' => 'id'])
            ->andWhere(['status' => Lease::STATUS_ACTIVE]);
    }

    public function getPayments()
    {
        return $this->hasMany(Payment::class, ['tenant_id' => 'id']);
    }

    public function getName()
    {
        return $this->user ? $this->user->name : 'Unknown';
    }

    public function getPhone()
    {
        return $this->user ? $this->user->phone : '';
    }
}
