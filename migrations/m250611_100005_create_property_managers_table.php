<?php

use yii\db\Migration;

class m250611_100005_create_property_managers_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%property_managers}}', [
            'id' => $this->primaryKey(),
            'property_id' => $this->integer()->notNull(),
            'manager_id' => $this->integer()->notNull(),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_pm_property', '{{%property_managers}}', 'property_id', '{{%properties}}', 'id', 'CASCADE');
        $this->addForeignKey('fk_pm_manager', '{{%property_managers}}', 'manager_id', '{{%users}}', 'id', 'CASCADE');
        $this->createIndex('idx_pm_property_manager', '{{%property_managers}}', ['property_id', 'manager_id'], true);
    }

    public function safeDown()
    {
        $this->dropTable('{{%property_managers}}');
    }
}
