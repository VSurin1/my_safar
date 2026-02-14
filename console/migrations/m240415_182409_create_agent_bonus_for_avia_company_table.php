<?php

use yii\db\Migration;

/**
 * Class m240415_182409_create_agent_bonus_for_avia_company_table
 */
class m240415_182409_create_agent_bonus_for_avia_company_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('agent_bonus_for_avia_company', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'avia_airline_id' => $this->integer()->notNull(),
            'price' => $this->decimal(15, 2)->defaultValue(0),
        ]);

        // Add foreign key constraint for user_id
        $this->addForeignKey(
            'fk-agent_bonus_for_avia_company-user_id',
            'agent_bonus_for_avia_company',
            'user_id',
            'user',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Add foreign key constraint for avia_airline_id
        $this->addForeignKey(
            'fk-agent_bonus_for_avia_company-avia_airline_id',
            'agent_bonus_for_avia_company',
            'avia_airline_id',
            'avia_airlines',
            'id',
            'CASCADE',
            'CASCADE'
        );

        // Add unique constraint
        $this->createIndex(
            'idx-agent_bonus_for_avia_company-user_id-avia_airline_id',
            'agent_bonus_for_avia_company',
            ['user_id', 'avia_airline_id'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Drop foreign keys first
        $this->dropForeignKey('fk-agent_bonus_for_avia_company-user_id', 'agent_bonus_for_avia_company');
        $this->dropForeignKey('fk-agent_bonus_for_avia_company-avia_airline_id', 'agent_bonus_for_avia_company');

        // Then drop the table
        $this->dropTable('agent_bonus_for_avia_company');
    }
}
