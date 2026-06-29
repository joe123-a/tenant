<?php

use yii\db\Migration;

class m250611_100013_create_audit_log_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%audit_log}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'action' => $this->string(100),
            'model' => $this->string(100),
            'model_id' => $this->integer(),
            'old_values' => $this->text(),
            'new_values' => $this->text(),
            'ip_address' => $this->string(45),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_audit_user', '{{%audit_log}}', 'user_id', '{{%users}}', 'id', 'SET NULL');
        $this->createIndex('idx_audit_model', '{{%audit_log}}', ['model', 'model_id']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%audit_log}}');
    }
}
