<?php

use yii\db\Migration;

/**
 * Class m240312_125321_add_column_note_avia_ticket_orders_table
 */
class m240312_125321_add_column_note_avia_ticket_orders_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_ticket_orders}}', 'note', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_ticket_orders}}', 'note');
    }

}
