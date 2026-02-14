<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%avia_tickets}}`.
 */
class m240319_205507_add_columns_to_avia_tickets_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_tickets}}', 'agent_price_economy_one_way', $this->decimal(15, 2)->defaultValue(0)->after('price_adult'));
        $this->addColumn('{{%avia_tickets}}', 'agent_price_business_one_way', $this->decimal(15, 2)->defaultValue(0)->after('price_adult'));
        $this->addColumn('{{%avia_tickets}}', 'agent_price_economy_round_trip', $this->decimal(15, 2)->defaultValue(0)->after('price_adult'));
        $this->addColumn('{{%avia_tickets}}', 'agent_price_business_round_trip', $this->decimal(15, 2)->defaultValue(0)->after('price_adult'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_tickets}}', 'agent_price_economy_one_way');
        $this->dropColumn('{{%avia_tickets}}', 'agent_price_business_one_way');
        $this->dropColumn('{{%avia_tickets}}', 'agent_price_economy_round_trip');
        $this->dropColumn('{{%avia_tickets}}', 'agent_price_business_round_trip');
    }
}
