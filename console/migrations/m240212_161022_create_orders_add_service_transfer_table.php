<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%orders_add_service_transfer}}`
 */
class m240212_161022_create_orders_add_service_transfer_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%orders_add_service_transfer}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'order_type' => "ENUM('transfer', 'tour', 'hotel', 'visa') NOT NULL",
            'add_service_id' => $this->integer()->notNull(),
            'port' => $this->string(255)->notNull(),
            'departure_way' => $this->string(255)->notNull(),
            'departure_way_date' => $this->string(255)->notNull(),
            'departure_way_time' => $this->string(255)->notNull(),
            'arrival_way' => $this->string(255)->notNull(),
            'arrival_way_date' => $this->string(255)->notNull(),
            'arrival_way_time' => $this->string(255)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%orders_add_service_transfer}}');
    }
}
