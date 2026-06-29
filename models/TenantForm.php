<?php

namespace app\models;

use app\components\AfricasTalkingService;
use app\components\NotificationService;
use Yii;
use yii\base\Model;

class TenantForm extends Model
{
    public $name;
    public $phone;
    public $email;
    public $national_id;
    public $emergency_contact_name;
    public $emergency_contact_phone;
    public $password;

    public function rules()
    {
        return [
            [['name', 'phone'], 'required'],
            [['name', 'emergency_contact_name'], 'string', 'max' => 150],
            [['phone', 'emergency_contact_phone'], 'string', 'max' => 20],
            [['email'], 'email'],
            [['national_id'], 'string', 'max' => 30],
            [['password'], 'string', 'min' => 6],
        ];
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Full Name',
            'phone' => 'Phone Number',
            'email' => 'Email (optional)',
            'national_id' => 'National ID',
            'emergency_contact_name' => 'Emergency Contact Name',
            'emergency_contact_phone' => 'Emergency Contact Phone',
            'password' => 'Temporary Password',
        ];
    }

    public function save(): ?Tenant
    {
        if (!$this->validate()) {
            return null;
        }

        $phone = User::normalizePhone($this->phone);
        if (User::find()->where(['phone' => $phone])->exists()) {
            $this->addError('phone', 'This phone number is already registered.');
            return null;
        }

        $password = $this->password ?: Yii::$app->security->generateRandomString(8);

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $user = new User();
            $user->name = $this->name;
            $user->phone = $phone;
            $user->email = $this->email;
            $user->role = User::ROLE_TENANT;
            $user->setPassword($password);
            $user->generateAuthKey();
            $user->save(false);

            $tenant = new Tenant();
            $tenant->user_id = $user->id;
            $tenant->national_id = $this->national_id;
            $tenant->emergency_contact_name = $this->emergency_contact_name;
            $tenant->emergency_contact_phone = $this->emergency_contact_phone
                ? User::normalizePhone($this->emergency_contact_phone) : null;
            $tenant->save(false);

            $auth = Yii::$app->authManager;
            $role = $auth->getRole('tenant');
            if ($role) {
                $auth->assign($role, $user->id);
            }

            $transaction->commit();

            $sms = Yii::createObject(AfricasTalkingService::class);
            $sms->sendSms($phone, "Welcome to RentFlow! Login: {$phone} Pass: {$password}. Portal: " . Yii::$app->urlManager->createAbsoluteUrl(['/portal/dashboard/index']), $user->id);

            return $tenant;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->addError('name', $e->getMessage());
            return null;
        }
    }
}
