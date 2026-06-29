<?php

use yii\db\Migration;

class m250611_100012_create_sms_log_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%sms_log}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'phone' => $this->string(20),
            'message' => $this->text(),
            'status' => $this->string(20),
            'provider' => $this->string(30),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_sms_user', '{{%sms_log}}', 'user_id', '{{%users}}', 'id', 'SET NULL');
    }

    public function safeDown()
    {
        $this->dropTable('{{%sms_log}}');
    }
}
