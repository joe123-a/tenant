<?php

use yii\db\Migration;

class m250611_100003_create_properties_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%properties}}', [
            'id' => $this->primaryKey(),
            'owner_id' => $this->integer()->notNull(),
            'name' => $this->string(200)->notNull(),
            'address' => $this->text()->notNull(),
            'city' => $this->string(100)->defaultValue('Kampala'),
            'total_units' => $this->integer()->defaultValue(0),
            'description' => $this->text(),
            'status' => $this->smallInteger()->defaultValue(1),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_properties_owner', '{{%properties}}', 'owner_id', '{{%users}}', 'id', 'CASCADE');
        $this->createIndex('idx_properties_owner', '{{%properties}}', 'owner_id');
        $this->createIndex('idx_properties_city', '{{%properties}}', 'city');
    }

    public function safeDown()
    {
        $this->dropTable('{{%properties}}');
    }
}
