<?php

use yii\db\Migration;

class m250611_100009_create_payment_transactions_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%payment_transactions}}', [
            'id' => $this->primaryKey(),
            'payment_id' => $this->integer(),
            'provider' => $this->string(20),
            'phone' => $this->string(20),
            'amount' => $this->decimal(12, 2),
            'reference' => $this->string(100),
            'provider_ref' => $this->string(100),
            'status' => $this->string(20),
            'raw_response' => $this->text(),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_pt_payment', '{{%payment_transactions}}', 'payment_id', '{{%payments}}', 'id', 'SET NULL');
        $this->createIndex('idx_pt_payment', '{{%payment_transactions}}', 'payment_id');
        $this->createIndex('idx_pt_reference', '{{%payment_transactions}}', 'reference');
    }

    public function safeDown()
    {
        $this->dropTable('{{%payment_transactions}}');
    }
}
