<?php

namespace app\models;

/**
 * @property int $id
 * @property int $lease_id
 * @property int $tenant_id
 * @property float $amount
 * @property string $due_date
 * @property string|null $payment_date
 * @property string|null $month_for
 * @property string $method
 * @property string $status
 */
class Payment extends BaseModel
{
    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_PARTIAL = 'partial';
    const STATUS_OVERDUE = 'overdue';

    public static function tableName()
    {
        return '{{%payments}}';
    }

    public function rules()
    {
        return [
            [['lease_id', 'tenant_id', 'amount', 'due_date'], 'required'],
            [['lease_id', 'tenant_id', 'created_at', 'updated_at'], 'integer'],
            [['amount'], 'number', 'min' => 0],
            [['due_date', 'payment_date'], 'safe'],
            [['month_for'], 'string', 'max' => 7],
            [['method', 'status'], 'string', 'max' => 20],
            [['transaction_ref'], 'string', 'max' => 100],
            [['notes'], 'string'],
            [['method'], 'in', 'range' => array_keys(self::getMethods())],
            [['status'], 'in', 'range' => array_keys(self::getStatuses())],
            [['method'], 'default', 'value' => 'momo_mtn'],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'lease_id' => 'Lease',
            'tenant_id' => 'Tenant',
            'amount' => 'Amount (UGX)',
            'due_date' => 'Due Date',
            'payment_date' => 'Payment Date',
            'month_for' => 'Month',
            'method' => 'Payment Method',
            'status' => 'Status',
            'transaction_ref' => 'Transaction Reference',
        ];
    }

    public static function getStatuses()
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_FAILED => 'Failed',
            self::STATUS_PARTIAL => 'Partial',
            self::STATUS_OVERDUE => 'Overdue',
        ];
    }

    public static function getMethods()
    {
        return [
            'momo_mtn' => 'MTN Mobile Money',
            'momo_airtel' => 'Airtel Money',
            'cash' => 'Cash',
            'bank' => 'Bank Transfer',
        ];
    }

    public function getLease()
    {
        return $this->hasOne(Lease::class, ['id' => 'lease_id']);
    }

    public function getTenant()
    {
        return $this->hasOne(Tenant::class, ['id' => 'tenant_id']);
    }

    public function getDaysOverdue()
    {
        if ($this->status === self::STATUS_COMPLETED) {
            return 0;
        }
        $due = strtotime($this->due_date);
        $now = strtotime(date('Y-m-d'));
        return max(0, (int) (($now - $due) / 86400));
    }
}
