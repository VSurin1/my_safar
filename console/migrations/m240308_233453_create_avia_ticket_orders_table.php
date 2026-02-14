<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_ticket_orders}}`.
 */
class m240308_233453_create_avia_ticket_orders_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_ticket_orders}}', [
            'id' => $this->primaryKey(),
            'avia_ticket_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'quantity_adults' => $this->integer()->notNull(),
            'quantity_children' => $this->integer()->notNull(),
            'quantity_infants' => $this->integer()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);

        // Add foreign keys
        $this->addForeignKey('fk_avia_ticket_orders_ticket_id', '{{%avia_ticket_orders}}', 'avia_ticket_id', '{{%avia_tickets}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_avia_ticket_orders_user_id', '{{%avia_ticket_orders}}', 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_ticket_orders}}');
    }
}
