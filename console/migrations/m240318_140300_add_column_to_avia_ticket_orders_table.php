<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_ticket_orders}}`.
 */
class m240318_140300_add_column_to_avia_ticket_orders_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_ticket_orders}}', 'avia_ticket_back_id', $this->integer()->after('avia_ticket_id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_ticket_orders}}', 'avia_ticket_back_id');
    }
}
