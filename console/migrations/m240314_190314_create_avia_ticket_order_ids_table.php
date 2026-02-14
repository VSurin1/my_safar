<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_ticket_order_ids}}`.
 */
class m240314_190314_create_avia_ticket_order_ids_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_ticket_order_ids}}', [
            'id' => $this->primaryKey(),
            'avia_ticket_order_id' => $this->integer()->notNull(),
            'avia_ticket_order_tourist_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-avia_ticket_order_ids-avia_ticket_order_id',
            '{{%avia_ticket_order_ids}}',
            'avia_ticket_order_id',
            '{{%avia_ticket_orders}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-avia_ticket_order_ids-avia_ticket_order_tourist_id',
            '{{%avia_ticket_order_ids}}',
            'avia_ticket_order_tourist_id',
            '{{%avia_ticket_order_tourists}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_ticket_order_ids}}');
    }
}
