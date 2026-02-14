<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_transfers}}`.
 */
class m240308_232907_create_avia_transfers_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_transfers}}', [
            'id' => $this->primaryKey(),
            'avia_ticket_id' => $this->integer()->notNull(),
            'city_departure_id' => $this->integer()->notNull(),
            'flight_name' => $this->string()->notNull(),
            'name_avia_company' => $this->string()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);

        // Add foreign key
        $this->addForeignKey('fk_avia_transfers_ticket_id', '{{%avia_transfers}}', 'avia_ticket_id', '{{%avia_tickets}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_avia_transfers_city_departure_id', '{{%avia_transfers}}', 'city_departure_id', '{{%city}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_transfers}}');
    }
}
