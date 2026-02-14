<?php

use yii\db\Migration;

/**
 * Handles the creation of table `table_order_invoices`.
 */
class m240417_072358_create_table_order_invoices_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('order_invoices', [
            'id' => $this->primaryKey(),
            'object_id' => $this->integer()->notNull(),
            'type_order' => "ENUM('tour', 'visa', 'transfer', 'hotel', 'avia') NOT NULL",
            'type' => "ENUM('for_pay', 'paid') NOT NULL",
            'status' => "ENUM('confirmed', 'not_confirmed') DEFAULT 'not_confirmed' NOT NULL",
            'file' => $this->string(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->dateTime()->null(),
        ]);

        $this->createIndex('idx-unique-object_id-type_order-type', 'order_invoices', ['object_id', 'type_order', 'type'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-unique-object_id-type_order-type', 'order_invoices');

        $this->dropTable('order_invoices');
    }
}
