<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_ticket_orders}}`.
 */
class m240319_230646_add_column_to_avia_ticket_orders_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_ticket_orders}}', 'pnr', $this->string(10));
        $this->update('{{%avia_ticket_orders}}', ['pnr' => new \yii\db\Expression('CONCAT(\'PNR\', LPAD(FLOOR(RAND() * 100000), 5, \'0\'))')]);
        $this->createIndex('idx-avia_ticket_orders-pnr', '{{%avia_ticket_orders}}', 'pnr', true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_ticket_orders}}', 'pnr');
    }
}
