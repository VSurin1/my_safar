<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%sub_agent}}`.
 */
class m231017_110805_create_sub_agent_table extends Migration
{
    private static string $tableName = '{{%sub_agent}}';
    private static string $fkAgent = 'fk-sub_agent-agent-user';
    private static string $fkSubAgent = 'fk-sub_agent-sub_agent-user';
    private static string $idxUniqueAgentSubAgent = 'idx_unique-agent-sub_agent';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'agent_id' => $this->integer()->notNull(),
            'sub_agent_id' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            self::$idxUniqueAgentSubAgent,
            self::$tableName,
            ['agent_id', 'sub_agent_id'],
            true
        );

        $this->addForeignKey(self::$fkAgent, self::$tableName, 'agent_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkSubAgent, self::$tableName, 'sub_agent_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::$tableName);
    }

}
