<?php

namespace app\models;

use Yii;
use yii\base\NotSupportedException;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $name
 * @property string|null $email
 * @property string $phone
 * @property string $password_hash
 * @property string $role
 * @property int $status
 * @property string|null $auth_key
 * @property string|null $access_token
 * @property string|null $password_reset_token
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class User extends BaseModel implements IdentityInterface
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    const ROLE_SUPERADMIN = 'superadmin';
    const ROLE_LANDLORD = 'landlord';
    const ROLE_MANAGER = 'manager';
    const ROLE_TENANT = 'tenant';

    public static function tableName()
    {
        return '{{%users}}';
    }

    public function rules()
    {
        return [
            [['name', 'phone', 'role'], 'required'],
            [['status', 'created_at', 'updated_at'], 'integer'],
            [['name', 'email'], 'string', 'max' => 150],
            [['phone'], 'string', 'max' => 20],
            [['password_hash'], 'string', 'max' => 255],
            [['role'], 'string', 'max' => 20],
            [['role'], 'in', 'range' => array_keys(self::getRoles())],
            [['auth_key'], 'string', 'max' => 32],
            [['access_token', 'password_reset_token'], 'string', 'max' => 255],
            [['email'], 'email'],
            [['email', 'phone'], 'unique'],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Full Name',
            'email' => 'Email',
            'phone' => 'Phone Number',
            'role' => 'Role',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function getRoles()
    {
        return [
            self::ROLE_SUPERADMIN => 'Super Admin',
            self::ROLE_LANDLORD => 'Landlord',
            self::ROLE_MANAGER => 'Manager',
            self::ROLE_TENANT => 'Tenant',
        ];
    }

    public static function findIdentity($id)
    {
        return static::findOne(['id' => $id, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return static::findOne(['access_token' => $token, 'status' => self::STATUS_ACTIVE]);
    }

    public static function findByPhone($phone)
    {
        $normalized = self::normalizePhone($phone);
        return static::find()
            ->where(['phone' => $normalized])
            ->orWhere(['phone' => $phone])
            ->andWhere(['status' => self::STATUS_ACTIVE])
            ->one();
    }

    public static function normalizePhone($phone)
    {
        $phone = preg_replace('/\D/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '256' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '256')) {
            $phone = '256' . $phone;
        }
        return '+' . $phone;
    }

    public function getId()
    {
        return $this->id;
    }

    public function getAuthKey()
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey)
    {
        return $this->auth_key === $authKey;
    }

    public function validatePassword($password)
    {
        return Yii::$app->security->validatePassword($password, $this->password_hash);
    }

    public function setPassword($password)
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey()
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function generateAccessToken()
    {
        $this->access_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function generatePasswordResetToken()
    {
        $this->password_reset_token = Yii::$app->security->generateRandomString() . '_' . time();
    }

    public function removePasswordResetToken()
    {
        $this->password_reset_token = null;
    }

    public function isSuperAdmin()
    {
        return $this->role === self::ROLE_SUPERADMIN;
    }

    public function isLandlord()
    {
        return $this->role === self::ROLE_LANDLORD;
    }

    public function isManager()
    {
        return $this->role === self::ROLE_MANAGER;
    }

    public function isTenant()
    {
        return $this->role === self::ROLE_TENANT;
    }

    public function getTenantProfile()
    {
        return $this->hasOne(Tenant::class, ['user_id' => 'id']);
    }

    public function getProperties()
    {
        return $this->hasMany(Property::class, ['owner_id' => 'id']);
    }

    public function getSubscription()
    {
        return $this->hasOne(LandlordSubscription::class, ['landlord_id' => 'id'])
            ->andWhere(['status' => 'active'])
            ->orderBy(['id' => SORT_DESC]);
    }

    public function getManagedProperties()
    {
        return $this->hasMany(Property::class, ['id' => 'property_id'])
            ->viaTable('{{%property_managers}}', ['manager_id' => 'id']);
    }

    public function getLandlordId()
    {
        if ($this->isLandlord()) {
            return $this->id;
        }
        if ($this->isManager()) {
            $pm = PropertyManager::find()->where(['manager_id' => $this->id])->one();
            return $pm ? $pm->property->owner_id : null;
        }
        return null;
    }
}
