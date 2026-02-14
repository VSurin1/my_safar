<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%hotel_order}}`.
 */
class m230918_171151_add_columns_to_hotel_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('hotel_order', 'adults', $this->integer()->notNull()->defaultValue(1));
        $this->addColumn('hotel_order', 'childrens', $this->integer()->notNull()->defaultValue(0));
        $this->addColumn('hotel_order', 'babies', $this->integer()->notNull()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('hotel_order', 'adults');
        $this->dropColumn('hotel_order', 'childrens');
        $this->dropColumn('hotel_order', 'babies');
    }

}
