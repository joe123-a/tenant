<?php

use yii\db\Migration;

class m250611_100011_create_notifications_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%notifications}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'type' => $this->string(50),
            'title' => $this->string(200),
            'message' => $this->text(),
            'is_read' => $this->boolean()->defaultValue(false),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_notifications_user', '{{%notifications}}', 'user_id', '{{%users}}', 'id', 'CASCADE');
        $this->createIndex('idx_notifications_user', '{{%notifications}}', ['user_id', 'is_read']);
    }

    public function safeDown()
    {
        $this->dropTable('{{%notifications}}');
    }
}
