<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%order}}`.
 */
class m250722_155410_add_columns_to_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order', 'admin_price', $this->decimal(10, 2)->null()->after('price'));
        $this->addColumn('order', 'admin_price_with_sale', $this->decimal(10, 2)->null()->after('admin_price'));
        $this->addColumn('order', 'admin_price_comment', $this->text()->null()->after('admin_price_with_sale'));
        $this->addColumn('order', 'admin_price_date', $this->dateTime()->null()->after('admin_price_comment'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order', 'admin_price');
        $this->dropColumn('order', 'admin_price_with_sale');
        $this->dropColumn('order', 'admin_price_comment');
        $this->dropColumn('order', 'admin_price_date');
    }
}
