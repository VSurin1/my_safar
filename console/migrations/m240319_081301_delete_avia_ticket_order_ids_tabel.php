<?php

use yii\db\Migration;

/**
 * Class m240319_081301_delete_avia_ticket_order_ids_tabel
 */
class m240319_081301_delete_avia_ticket_order_ids_tabel extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('{{%avia_ticket_order_ids}}');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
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
}
