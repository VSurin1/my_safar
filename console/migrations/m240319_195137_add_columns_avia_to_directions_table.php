<?php

use yii\db\Migration;

/**
 * Class m240319_195137_add_columns_avia_to_directions_table
 */
class m240319_195137_add_columns_avia_to_directions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%avia_directions}}', 'agent_price_economy_one_way', $this->decimal(15, 2)->defaultValue(0)->after('city_arrival_id'));
        $this->addColumn('{{%avia_directions}}', 'agent_price_business_one_way', $this->decimal(15, 2)->defaultValue(0)->after('city_arrival_id'));
        $this->addColumn('{{%avia_directions}}', 'agent_price_economy_round_trip', $this->decimal(15, 2)->defaultValue(0)->after('city_arrival_id'));
        $this->addColumn('{{%avia_directions}}', 'agent_price_business_round_trip', $this->decimal(15, 2)->defaultValue(0)->after('city_arrival_id'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%avia_directions}}', 'agent_price_economy_one_way');
        $this->dropColumn('{{%avia_directions}}', 'agent_price_business_one_way');
        $this->dropColumn('{{%avia_directions}}', 'agent_price_economy_round_trip');
        $this->dropColumn('{{%avia_directions}}', 'agent_price_business_round_trip');
    }
}
