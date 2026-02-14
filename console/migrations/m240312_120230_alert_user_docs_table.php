<?php

use yii\db\Migration;

/**
 * Class m240312_120230_alert_user_docs_table
 */
class m240312_120230_alert_user_docs_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%user_docs}}', 'order_type', "ENUM('transfer','tour','hotel','visa','excursion','avia') NOT NULL");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%user_docs}}', 'order_type', "ENUM('transfer','tour','hotel','visa','excursion') NOT NULL");
    }
}
