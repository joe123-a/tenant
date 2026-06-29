<?php

use yii\db\Migration;

class m250611_100002_create_landlord_subscriptions_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%landlord_subscriptions}}', [
            'id' => $this->primaryKey(),
            'landlord_id' => $this->integer()->notNull(),
            'plan' => $this->string(20)->defaultValue('basic'),
            'price_ugx' => $this->integer()->notNull(),
            'max_units' => $this->integer()->defaultValue(5),
            'start_date' => $this->date()->notNull(),
            'end_date' => $this->date(),
            'status' => $this->string(20)->defaultValue('active'),
            'created_at' => $this->integer(),
        ]);

        $this->addForeignKey('fk_subscriptions_landlord', '{{%landlord_subscriptions}}', 'landlord_id', '{{%users}}', 'id', 'CASCADE');
        $this->execute("ALTER TABLE {{%landlord_subscriptions}} ADD CONSTRAINT chk_subscriptions_plan CHECK (plan IN ('basic','standard','pro','agency'))");
    }

    public function safeDown()
    {
        $this->dropTable('{{%landlord_subscriptions}}');
    }
}
