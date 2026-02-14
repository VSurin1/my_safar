<?php

use yii\db\Migration;

/**
 * Class m240909_113724_add_colum_travel_time_avia_tickets_table
 */
class m240909_113724_add_colum_travel_time_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_tickets}}', 'travel_time', $this->string(255)->after('time_arrival'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_tickets}}', 'travel_time');
    }
}
