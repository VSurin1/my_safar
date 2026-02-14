<?php

use yii\db\Migration;

/**
 * Class m240327_133821_alert_avia_transfers_table
 */
class m240327_133821_alert_avia_transfers_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_transfers}}', 'time_departure', $this->dateTime()->after('flight_name'));
        $this->addColumn('{{%avia_transfers}}', 'time_arrival', $this->dateTime()->after('time_departure'));
        $this->addColumn('{{%avia_transfers}}', 'flight_wait_time', $this->time()->after('time_arrival'));
        $this->addColumn('{{%avia_transfers}}', 'class', "ENUM('economy','business') NOT NULL AFTER `flight_wait_time`");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_transfers}}', 'time_departure');
        $this->dropColumn('{{%avia_transfers}}', 'time_arrival');
        $this->dropColumn('{{%avia_transfers}}', 'flight_wait_time');
        $this->dropColumn('{{%avia_transfers}}', 'class');
    }

}
