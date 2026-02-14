<?php

use yii\db\Migration;

/**
 * Class m230817_153940_add_fields_to_hotel_table
 */
class m230817_153940_add_fields_to_hotel_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Add other columns
        $this->addColumn('{{%hotel}}', 'settlement_time', $this->time()->null());
        $this->addColumn('{{%hotel}}', 'eviction_time', $this->time()->null());

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%hotel}}', 'settlement_time');
        $this->dropColumn('{{%hotel}}', 'eviction_time');
    }
}
