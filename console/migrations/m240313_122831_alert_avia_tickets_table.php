<?php

use yii\db\Migration;

/**
 * Class m240313_122831_alert_avia_tickets_table
 */
class m240313_122831_alert_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%avia_tickets}}', 'class');
        $this->addColumn('{{%avia_tickets}}', 'class', "ENUM('economy','business') NOT NULL AFTER `flight_name`");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_tickets}}', 'class');
        $this->addColumn('{{%avia_tickets}}', 'class', "ENUM('Эконом', 'Стандарт') NOT NULL AFTER `flight_name`");
    }

}
