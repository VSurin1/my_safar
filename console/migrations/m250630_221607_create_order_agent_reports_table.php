<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order_agent_reports}}`.
 */
class m250630_221607_create_order_agent_reports_table extends Migration
{
    public function safeUp()
    {
        $this->createTable('order_agent_reports', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull()->unique(),
            'ticket' => $this->decimal(10, 2)->defaultValue(0),
            'visa' => $this->decimal(10, 2)->defaultValue(0),
            'insurance' => $this->decimal(10, 2)->defaultValue(0),
            'apartment' => $this->decimal(10, 2)->defaultValue(0),
            'transfer' => $this->decimal(10, 2)->defaultValue(0),
            'other' => $this->decimal(10, 2)->defaultValue(0),
            'agency_reward' => $this->decimal(10, 2)->defaultValue(0),
            'status' => "ENUM('approve') DEFAULT NULL",
        ]);

        $this->addForeignKey(
            'fk-order_agent_reports-order_id',
            'order_agent_reports',
            'order_id',
            'order',
            'id',
            'CASCADE'
        );
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk-order_agent_reports-order_id', 'order_agent_reports');
        $this->dropTable('{{%order_agent_reports}}');
    }
}
