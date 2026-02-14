<?php

use yii\db\Migration;

/**
 * Class m230920_131237_add_price_visa_column_to_tour_core_table
 */
class m230920_131237_add_price_visa_column_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'price_visa', $this->float()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'price_visa');
    }
}
