<?php

use yii\db\Migration;

/**
 * Class m240415_175454_agent_bonus
 */
class m240415_175454_agent_bonus extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('agent_bonus', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'type' => "ENUM('tour', 'transfer', 'visa', 'avia')",
            'agent_percent_price' => $this->integer(),
            'agent_fix_price' => $this->decimal(15, 2)->defaultValue(0),
            'agent_price_business_one_way' => $this->decimal(15, 2)->defaultValue(0),
            'agent_price_economy_one_way' => $this->decimal(15, 2)->defaultValue(0),
            'agent_price_business_round_trip' => $this->decimal(15, 2)->defaultValue(0),
            'agent_price_economy_round_trip' => $this->decimal(15, 2)->defaultValue(0),
        ]);

        $this->addForeignKey(
            'fk-agent_bonus-user_id',
            'agent_bonus',
            'user_id',
            'user',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Add unique constraint
        $this->createIndex(
            'idx-agent_bonus-user_id-type',
            'agent_bonus',
            ['user_id', 'type'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Then drop foreign key
        $this->dropForeignKey('fk-agent_bonus-user_id', 'agent_bonus');

        // Finally drop the table
        $this->dropTable('agent_bonus');
    }

}
