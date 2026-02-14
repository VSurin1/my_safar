<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%orders_add_service_standard}}`.
 */
class m240212_173254_create_orders_add_service_standard_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%orders_add_service_standard}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'order_type' => "ENUM('transfer', 'tour', 'hotel', 'visa') NOT NULL",
            'add_service_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%orders_add_service_standard}}');
    }
}
