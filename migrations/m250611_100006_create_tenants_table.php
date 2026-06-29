<?php

use yii\db\Migration;

class m250611_100006_create_tenants_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%tenants}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'national_id' => $this->string(30),
            'emergency_contact_name' => $this->string(150),
            'emergency_contact_phone' => $this->string(20),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_tenants_user', '{{%tenants}}', 'user_id', '{{%users}}', 'id', 'SET NULL');
        $this->createIndex('idx_tenants_user', '{{%tenants}}', 'user_id');
    }

    public function safeDown()
    {
        $this->dropTable('{{%tenants}}');
    }
}
