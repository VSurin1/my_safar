<?php

use yii\db\Migration;

/**
 * Class m240312_023802_alert_order_conversations_table
 */
class m240312_023802_alert_order_conversations_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%order_conversations}}', 'order_type', "ENUM('transfer', 'tour', 'hotel', 'visa', 'avia') NOT NULL");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%order_conversations}}', 'order_type', "ENUM('transfer', 'tour', 'hotel', 'visa') NOT NULL");
    }
}
