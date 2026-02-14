<?php

use yii\db\Migration;

/**
 * Class m200427_132840_agent_balance_table
 */
class m200427_132840_agent_balance_table extends Migration
{
    private static $tableName = '{{%agent_general_information}}';
    private static $logTableName = '{{%agent_balance_log}}';
    private static $fkUserName = 'fk-agent_balance_log-user';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'balance', $this->decimal(15, 2)->defaultValue('0.0')->notNull());

        $this->createTable(self::$logTableName, [
            'id' => $this->bigPrimaryKey(),
            'user_id' => $this->integer()->notNull(),
            'type' => $this->smallInteger(1)->notNull(),
            'change' => $this->decimal(15, 2)->notNull(),
            'created_at' => $this->dateTime(),
            'comment' => $this->text(),
        ]);
        $this->addForeignKey(self::$fkUserName, self::$logTableName, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'balance');
        $this->dropForeignKey(self::$fkUserName, self::$logTableName);
        $this->dropTable(self::$logTableName);
    }
}
