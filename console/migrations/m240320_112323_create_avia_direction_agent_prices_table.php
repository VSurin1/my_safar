<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_direction_agent_prices}}`.
 */
class m240320_112323_create_avia_direction_agent_prices_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_direction_agent_prices}}', [
            'id' => $this->primaryKey(),
            'avia_direction_id' => $this->integer()->notNull(),
            'avia_airline_id' => $this->integer()->notNull(),
            'value' => $this->decimal(15, 2)->defaultValue(0)
        ]);

        $this->addForeignKey('fk_avia_direction_agent_prices_direction_id', '{{%avia_direction_agent_prices}}', 'avia_direction_id', '{{%avia_directions}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('fk_avia_direction_agent_prices_avia_airline_id', '{{%avia_direction_agent_prices}}', 'avia_airline_id', '{{%avia_airlines}}', 'id', 'CASCADE', 'CASCADE');
        $this->createIndex('idx-avia_direction_agent_prices-unique', '{{%avia_direction_agent_prices}}', ['avia_direction_id', 'avia_airline_id'], true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_direction_agent_prices}}');
    }
}
