<?php

use yii\db\Migration;

class m250611_100004_create_units_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%units}}', [
            'id' => $this->primaryKey(),
            'property_id' => $this->integer()->notNull(),
            'unit_number' => $this->string(20)->notNull(),
            'floor' => $this->smallInteger()->defaultValue(0),
            'bedrooms' => $this->smallInteger()->defaultValue(1),
            'bathrooms' => $this->smallInteger()->defaultValue(1),
            'rent_amount' => $this->decimal(12, 2)->notNull(),
            'status' => $this->string(20)->defaultValue('vacant'),
            'description' => $this->text(),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_units_property', '{{%units}}', 'property_id', '{{%properties}}', 'id', 'CASCADE');
        $this->createIndex('idx_units_property', '{{%units}}', 'property_id');
        $this->execute("ALTER TABLE {{%units}} ADD CONSTRAINT chk_units_status CHECK (status IN ('vacant','occupied','maintenance'))");
    }

    public function safeDown()
    {
        $this->dropTable('{{%units}}');
    }
}
