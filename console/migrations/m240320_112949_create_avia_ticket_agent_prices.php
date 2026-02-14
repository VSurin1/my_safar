<?php

use yii\db\Migration;

/**
 * Class m240320_112949_create_avia_ticket_agent_prices
 */
class m240320_112949_create_avia_ticket_agent_prices extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_ticket_agent_prices}}', [
            'id' => $this->primaryKey(),
            'avia_ticket_id' => $this->integer()->notNull(),
            'avia_airline_id' => $this->integer()->notNull(),
            'value' => $this->decimal(15, 2)->defaultValue(0)
        ]);

        $this->addForeignKey('fk_avia_ticket_agent_prices_avia_ticket_id', '{{%avia_ticket_agent_prices}}', 'avia_ticket_id', '{{%avia_tickets}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_avia_ticket_agent_prices_avia_airline_id', '{{%avia_ticket_agent_prices}}', 'avia_airline_id', '{{%avia_airlines}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-avia_ticket_agent_prices-unique', '{{%avia_ticket_agent_prices}}', ['avia_ticket_id', 'avia_airline_id'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_ticket_agent_prices}}');
    }
}
