<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%transfer_order}}`.
 */
class m240501_180010_add_time_of_arrival_column_to_transfer_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('transfer_order', 'time_of_arrival', $this->time()->notNull()->after('time_of_departure'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('transfer_order', 'time_of_arrival');
    }
}
