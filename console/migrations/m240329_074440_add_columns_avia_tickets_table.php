<?php

use yii\db\Migration;

/**
 * Class m240329_074440_add_columns_avia_tickets_table
 */
class m240329_074440_add_columns_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_tickets}}', 'departure_ticket_id', $this->integer()->after('agent_price_economy_one_way'));
        $this->addColumn('{{%avia_tickets}}', 'arrival_ticket_id', $this->integer()->after('departure_ticket_id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_tickets}}', 'departure_ticket_id');
        $this->dropColumn('{{%avia_tickets}}', 'arrival_ticket_id');
    }

}
