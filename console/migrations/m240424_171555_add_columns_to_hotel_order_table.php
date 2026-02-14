<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%hotel_order}}`.
 */
class m240424_171555_add_columns_to_hotel_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('hotel_order', 'created_at', $this->integer()->notNull());
        $this->addColumn('hotel_order', 'updated_at', $this->integer()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('hotel_order', 'created_at');
        $this->dropColumn('hotel_order', 'updated_at');
    }
}
