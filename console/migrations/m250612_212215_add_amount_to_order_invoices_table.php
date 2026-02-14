<?php

use yii\db\Migration;

/**
 * Class m250612_212215_add_amount_to_order_invoices_table
 */
class m250612_212215_add_amount_to_order_invoices_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order_invoices', 'amount', $this->decimal(10, 2)->defaultValue(0)->after('status'));
        $this->addColumn('order_invoices', 'total_amount', $this->decimal(10, 2)->defaultValue(0)->after('amount'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order_invoices', 'amount');
        $this->dropColumn('order_invoices', 'total_amount');
    }

}
