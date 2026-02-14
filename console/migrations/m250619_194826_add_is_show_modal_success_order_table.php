<?php

use yii\db\Migration;

/**
 * Class m250619_194826_add_is_show_modal_success_order_table
 */
class m250619_194826_add_is_show_modal_success_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('order', 'is_show_modal_success_order', $this->boolean()->defaultValue(true));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('order', 'is_show_modal_success_order');
    }

}
