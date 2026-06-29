<?php

namespace app\models;

use app\components\AfricasTalkingService;
use app\components\NotificationService;
use Yii;
use yii\base\Model;

class LeaseForm extends Model
{
    public $unit_id;
    public $tenant_id;
    public $start_date;
    public $end_date;
    public $monthly_rent;
    public $security_deposit = 0;
    public $rent_due_day = 1;
    public $notes;

    public function rules()
    {
        return [
            [['unit_id', 'tenant_id', 'start_date', 'monthly_rent'], 'required'],
            [['unit_id', 'tenant_id', 'rent_due_day'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['monthly_rent', 'security_deposit'], 'number', 'min' => 0],
            [['rent_due_day'], 'integer', 'min' => 1, 'max' => 28],
            [['notes'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'unit_id' => 'Unit',
            'tenant_id' => 'Tenant',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'monthly_rent' => 'Monthly Rent (UGX)',
            'security_deposit' => 'Security Deposit (UGX)',
            'rent_due_day' => 'Rent Due Day of Month',
            'notes' => 'Notes',
        ];
    }

    public function save(): ?Lease
    {
        if (!$this->validate()) {
            return null;
        }

        $unit = Unit::findOne($this->unit_id);
        if (!$unit || $unit->status !== Unit::STATUS_VACANT) {
            $this->addError('unit_id', 'Unit is not available.');
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            $lease = new Lease();
            $lease->attributes = $this->attributes;
            $lease->status = Lease::STATUS_ACTIVE;
            $lease->save(false);

            $unit->status = Unit::STATUS_OCCUPIED;
            $unit->save(false);

            $this->generateInitialPayment($lease);

            $transaction->commit();

            $tenant = $lease->tenant;
            if ($tenant && $tenant->user) {
                NotificationService::create(
                    $tenant->user_id,
                    'lease_created',
                    'New Lease',
                    "Your lease for unit {$unit->unit_number} starts on {$lease->start_date}."
                );
                $sms = Yii::createObject(AfricasTalkingService::class);
                $sms->sendSms($tenant->user->phone,
                    "RentFlow: Lease confirmed. Unit {$unit->unit_number}. Rent UGX " . number_format($lease->monthly_rent) . "/mo. Due day: {$lease->rent_due_day}.",
                    $tenant->user_id
                );
            }

            return $lease;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->addError('unit_id', $e->getMessage());
            return null;
        }
    }

    private function generateInitialPayment(Lease $lease): void
    {
        $monthFor = date('Y-m');
        $dueDay = min((int)$lease->rent_due_day, (int)date('t'));
        $dueDate = date('Y-m-') . str_pad((string)$dueDay, 2, '0', STR_PAD_LEFT);

        $payment = new Payment();
        $payment->lease_id = $lease->id;
        $payment->tenant_id = $lease->tenant_id;
        $payment->amount = $lease->monthly_rent;
        $payment->due_date = $dueDate;
        $payment->month_for = $monthFor;
        $payment->status = Payment::STATUS_PENDING;
        $payment->save(false);
    }
}
