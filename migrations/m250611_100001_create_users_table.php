<?php

use yii\db\Migration;

class m250611_100001_create_users_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(150)->notNull(),
            'email' => $this->string(150)->unique(),
            'phone' => $this->string(20)->notNull()->unique(),
            'password_hash' => $this->string(255)->notNull(),
            'role' => $this->string(20)->notNull(),
            'status' => $this->smallInteger()->defaultValue(1),
            'auth_key' => $this->string(32),
            'access_token' => $this->string(255),
            'password_reset_token' => $this->string(255),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->execute("ALTER TABLE {{%users}} ADD CONSTRAINT chk_users_role CHECK (role IN ('superadmin','landlord','manager','tenant'))");
        $this->createIndex('idx_users_role', '{{%users}}', 'role');
        $this->createIndex('idx_users_status', '{{%users}}', 'status');
    }

    public function safeDown()
    {
        $this->dropTable('{{%users}}');
    }
}
