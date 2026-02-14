<?php

use yii\db\Migration;

/**
 * Class m240312_105733_alert_tables_order_services_tables
 */
class m240312_105733_alert_tables_order_services_tables extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('{{%orders_add_service_standard}}', 'order_type', "ENUM('transfer','tour','hotel','visa','avia') NOT NULL");
        $this->alterColumn('{{%orders_add_service_train}}', 'order_type', "ENUM('transfer','tour','hotel','visa','avia') NOT NULL");
        $this->alterColumn('{{%orders_add_service_transfer}}', 'order_type', "ENUM('transfer','tour','hotel','visa','avia') NOT NULL");
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->alterColumn('{{%orders_add_service_standard}}', 'order_type', "ENUM('transfer','tour','hotel','visa') NOT NULL");
        $this->alterColumn('{{%orders_add_service_train}}', 'order_type', "ENUM('transfer','tour','hotel','visa') NOT NULL");
        $this->alterColumn('{{%orders_add_service_transfer}}', 'order_type', "ENUM('transfer','tour','hotel','visa') NOT NULL");
    }
}
