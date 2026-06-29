<?php

namespace app\models;

/**
 * @property int $id
 * @property int $unit_id
 * @property int $tenant_id
 * @property string $start_date
 * @property string|null $end_date
 * @property float $monthly_rent
 * @property float $security_deposit
 * @property int $rent_due_day
 * @property string $status
 */
class Lease extends BaseModel
{
    const STATUS_ACTIVE = 'active';
    const STATUS_EXPIRED = 'expired';
    const STATUS_TERMINATED = 'terminated';

    public static function tableName()
    {
        return '{{%leases}}';
    }

    public function rules()
    {
        return [
            [['unit_id', 'tenant_id', 'start_date', 'monthly_rent'], 'required'],
            [['unit_id', 'tenant_id', 'rent_due_day', 'created_at', 'updated_at'], 'integer'],
            [['start_date', 'end_date'], 'safe'],
            [['monthly_rent', 'security_deposit'], 'number', 'min' => 0],
            [['status'], 'string', 'max' => 20],
            [['status'], 'in', 'range' => array_keys(self::getStatuses())],
            [['notes'], 'string'],
            [['rent_due_day'], 'integer', 'min' => 1, 'max' => 28],
            [['rent_due_day'], 'default', 'value' => 1],
            [['security_deposit'], 'default', 'value' => 0],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'unit_id' => 'Unit',
            'tenant_id' => 'Tenant',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'monthly_rent' => 'Monthly Rent (UGX)',
            'security_deposit' => 'Security Deposit (UGX)',
            'rent_due_day' => 'Rent Due Day',
            'status' => 'Status',
            'notes' => 'Notes',
        ];
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_EXPIRED => 'Expired',
            self::STATUS_TERMINATED => 'Terminated',
        ];
    }

    public function getUnit()
    {
        return $this->hasOne(Unit::class, ['id' => 'unit_id']);
    }

    public function getTenant()
    {
        return $this->hasOne(Tenant::class, ['id' => 'tenant_id']);
    }

    public function getPayments()
    {
        return $this->hasMany(Payment::class, ['lease_id' => 'id']);
    }

    public function getDaysRemaining()
    {
        if (!$this->end_date) {
            return null;
        }
        $end = strtotime($this->end_date);
        $now = strtotime(date('Y-m-d'));
        return max(0, (int) (($end - $now) / 86400));
    }

    public function getProgressPercent()
    {
        if (!$this->end_date) {
            return 100;
        }
        $start = strtotime($this->start_date);
        $end = strtotime($this->end_date);
        $now = time();
        $total = $end - $start;
        if ($total <= 0) {
            return 100;
        }
        $elapsed = $now - $start;
        return min(100, max(0, round(($elapsed / $total) * 100)));
    }
}
