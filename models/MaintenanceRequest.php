<?php

namespace app\models;

class MaintenanceRequest extends BaseModel
{
    public static function tableName()
    {
        return '{{%maintenance_requests}}';
    }

    public function rules()
    {
        return [
            [['unit_id', 'tenant_id', 'title'], 'required'],
            [['unit_id', 'tenant_id', 'assigned_to', 'created_at', 'resolved_at'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 200],
            [['priority'], 'in', 'range' => ['low', 'medium', 'high', 'urgent']],
            [['status'], 'in', 'range' => ['open', 'in_progress', 'resolved', 'closed']],
            [['priority'], 'default', 'value' => 'medium'],
            [['status'], 'default', 'value' => 'open'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'unit_id' => 'Unit',
            'tenant_id' => 'Tenant',
            'title' => 'Title',
            'description' => 'Description',
            'priority' => 'Priority',
            'status' => 'Status',
            'assigned_to' => 'Assigned To',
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

    public function getAssignee()
    {
        return $this->hasOne(User::class, ['id' => 'assigned_to']);
    }

    public function getPriorityBadgeClass()
    {
        return match ($this->priority) {
            'urgent' => 'danger',
            'high' => 'warning',
            'medium' => 'info',
            default => 'secondary',
        };
    }
}
