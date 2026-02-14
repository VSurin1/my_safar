<?php

use yii\db\Migration;

/**
 * Class m240219_123431_alert_tour_accommodation_table
 */
class m240219_123431_alert_tour_accommodation_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_accommodation}}', 'note', $this->string(255));
        $this->addColumn('{{%tour_accommodation}}', 'accommodation', $this->string(255));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_accommodation}}', 'note');
        $this->dropColumn('{{%tour_accommodation}}', 'accommodation');
    }

}
