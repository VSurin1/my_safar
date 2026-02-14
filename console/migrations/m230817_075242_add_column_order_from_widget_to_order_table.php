<?php

use yii\db\Migration;

/**
 * Class m230817_075242_add_column_order_from_widget_to_order_table
 */
class m230817_075242_add_column_order_from_widget_to_order_table extends Migration
{
    private $table = '{{%order}}';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn($this->table, 'order_from_widget', $this->tinyInteger(1)->after('tour_core_id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn($this->table, 'order_from_widget');
    }
}