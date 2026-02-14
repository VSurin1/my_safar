<?php

use yii\db\Migration;

/**
 * Class m240219_112713_alert_tour_airline_table
 */
class m240219_112713_alert_tour_airline_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_airline}}', 'class', "ENUM('business', 'economy') DEFAULT NULL");
        $this->addColumn('{{%tour_airline}}', 'time_of_travel', $this->string(255));
        $this->addColumn('{{%tour_airline}}', 'weight', $this->decimal(10, 2)->defaultValue(0.00));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_airline}}', 'class');
        $this->dropColumn('{{%tour_airline}}', 'time_of_travel');
        $this->dropColumn('{{%tour_airline}}', 'weight');
    }
}
