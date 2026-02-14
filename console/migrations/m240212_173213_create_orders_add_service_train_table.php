<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%orders_add_service_train}}`.
 */
class m240212_173213_create_orders_add_service_train_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%orders_add_service_train}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'order_type' => "ENUM('transfer', 'tour', 'hotel', 'visa') NOT NULL",
            'add_service_id' => $this->integer()->notNull(),
            'departure_way' => $this->string(255)->notNull(),
            'arrival_way' => $this->string(255)->notNull(),
            'date' => $this->string(255)->notNull(),
            'service' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%orders_add_service_train}}');
    }
}
