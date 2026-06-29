<?php

use yii\db\Migration;

class m250611_100007_create_leases_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%leases}}', [
            'id' => $this->primaryKey(),
            'unit_id' => $this->integer()->notNull(),
            'tenant_id' => $this->integer()->notNull(),
            'start_date' => $this->date()->notNull(),
            'end_date' => $this->date(),
            'monthly_rent' => $this->decimal(12, 2)->notNull(),
            'security_deposit' => $this->decimal(12, 2)->defaultValue(0),
            'rent_due_day' => $this->smallInteger()->defaultValue(1),
            'status' => $this->string(20)->defaultValue('active'),
            'notes' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_leases_unit', '{{%leases}}', 'unit_id', '{{%units}}', 'id', 'RESTRICT');
        $this->addForeignKey('fk_leases_tenant', '{{%leases}}', 'tenant_id', '{{%tenants}}', 'id', 'RESTRICT');
        $this->createIndex('idx_leases_unit', '{{%leases}}', 'unit_id');
        $this->createIndex('idx_leases_tenant', '{{%leases}}', 'tenant_id');
        $this->createIndex('idx_leases_status', '{{%leases}}', 'status');
        $this->execute("ALTER TABLE {{%leases}} ADD CONSTRAINT chk_leases_status CHECK (status IN ('active','expired','terminated'))");
    }

    public function safeDown()
    {
        $this->dropTable('{{%leases}}');
    }
}
