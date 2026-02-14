<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_ticket_orders}}`.
 */
class m240313_115724_add_columns_to_avia_ticket_orders_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_ticket_orders}}', 'status', $this->tinyInteger()->notNull()->defaultValue(2)->after('quantity_infants'));
        $this->addColumn('{{%avia_ticket_orders}}', 'status_is_changed', $this->tinyInteger()->defaultValue(1)->after('status'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_ticket_orders}}', 'status');
        $this->dropColumn('{{%avia_ticket_orders}}', 'status_is_changed');
    }
}
