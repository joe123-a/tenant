<?php

use yii\db\Migration;

class m250611_100008_create_payments_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%payments}}', [
            'id' => $this->primaryKey(),
            'lease_id' => $this->integer()->notNull(),
            'tenant_id' => $this->integer()->notNull(),
            'amount' => $this->decimal(12, 2)->notNull(),
            'due_date' => $this->date()->notNull(),
            'payment_date' => $this->date(),
            'month_for' => $this->string(7),
            'method' => $this->string(20)->defaultValue('momo_mtn'),
            'status' => $this->string(20)->defaultValue('pending'),
            'transaction_ref' => $this->string(100),
            'notes' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_payments_lease', '{{%payments}}', 'lease_id', '{{%leases}}', 'id', 'RESTRICT');
        $this->addForeignKey('fk_payments_tenant', '{{%payments}}', 'tenant_id', '{{%tenants}}', 'id', 'RESTRICT');
        $this->createIndex('idx_payments_lease', '{{%payments}}', 'lease_id');
        $this->createIndex('idx_payments_status', '{{%payments}}', 'status');
        $this->execute("ALTER TABLE {{%payments}} ADD CONSTRAINT chk_payments_method CHECK (method IN ('momo_mtn','momo_airtel','cash','bank'))");
        $this->execute("ALTER TABLE {{%payments}} ADD CONSTRAINT chk_payments_status CHECK (status IN ('pending','completed','failed','partial','overdue'))");
    }

    public function safeDown()
    {
        $this->dropTable('{{%payments}}');
    }
}
