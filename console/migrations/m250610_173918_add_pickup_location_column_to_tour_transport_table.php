<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%tour_transport}}`.
 */
class m250610_173918_add_pickup_location_column_to_tour_transport_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('tour_transport', 'pickup_location', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('tour_transport', 'pickup_location');
    }
}
