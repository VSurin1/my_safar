<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour}}`.
 */
class m240411_173337_add_bus_column_to_tour_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour', 'bus', $this->tinyInteger()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour', 'bus');
    }
}
