<?php

use yii\db\Migration;

class m250611_100010_create_maintenance_requests_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%maintenance_requests}}', [
            'id' => $this->primaryKey(),
            'unit_id' => $this->integer()->notNull(),
            'tenant_id' => $this->integer()->notNull(),
            'title' => $this->string(200)->notNull(),
            'description' => $this->text(),
            'priority' => $this->string(10)->defaultValue('medium'),
            'status' => $this->string(20)->defaultValue('open'),
            'assigned_to' => $this->integer(),
            'created_at' => $this->integer(),
            'resolved_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_mr_unit', '{{%maintenance_requests}}', 'unit_id', '{{%units}}', 'id', 'RESTRICT');
        $this->addForeignKey('fk_mr_tenant', '{{%maintenance_requests}}', 'tenant_id', '{{%tenants}}', 'id', 'RESTRICT');
        $this->addForeignKey('fk_mr_assigned', '{{%maintenance_requests}}', 'assigned_to', '{{%users}}', 'id', 'SET NULL');
        $this->execute("ALTER TABLE {{%maintenance_requests}} ADD CONSTRAINT chk_mr_priority CHECK (priority IN ('low','medium','high','urgent'))");
        $this->execute("ALTER TABLE {{%maintenance_requests}} ADD CONSTRAINT chk_mr_status CHECK (status IN ('open','in_progress','resolved','closed'))");
    }

    public function safeDown()
    {
        $this->dropTable('{{%maintenance_requests}}');
    }
}
