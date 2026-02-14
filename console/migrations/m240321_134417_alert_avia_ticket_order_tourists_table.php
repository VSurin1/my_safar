<?php

use yii\db\Migration;

/**
 * Class m240321_134417_alert_avia_ticket_order_tourists_table
 */
class m240321_134417_alert_avia_ticket_order_tourists_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%avia_ticket_order_tourists}}', 'person_category', "ENUM('MRS', 'MR', 'CHD', 'INF') NOT NULL");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%avia_ticket_order_tourists}}', 'person_category', $this->text()->notNull());
    }
}
