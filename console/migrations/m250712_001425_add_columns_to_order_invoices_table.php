<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%order_invoices}}`.
 */
class m250712_001425_add_columns_to_order_invoices_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order_invoices', 'amount_usd', $this->decimal(10, 2)->defaultValue(0)->after('total_amount'));
        $this->addColumn('order_invoices', 'total_amount_usd', $this->decimal(10, 2)->defaultValue(0)->after('amount_usd'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order_invoices', 'amount_usd');
        $this->dropColumn('order_invoices', 'total_amount_usd');
    }
}
