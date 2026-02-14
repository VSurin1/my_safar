<?php

use yii\db\Migration;

/**
 * Class m230917_103040_alert_table_tour_accommodation
 */
class m230917_103040_alert_table_tour_accommodation extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%tour_accommodation}}', 'meal', $this->string(150)->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%tour_accommodation}}', 'meal', $this->string(150)->notNull());
    }

}
