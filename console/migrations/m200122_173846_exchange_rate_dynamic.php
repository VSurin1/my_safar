<?php

use yii\db\Migration;

/**
 * Class m200122_173846_exchange_rate_dynamic
 */
class m200122_173846_exchange_rate_dynamic extends Migration
{
    private static $tableName = '{{%exchange_rate_dynamic}}';
    private static $fkERName = 'fk-exchange_rate_dynamic-exchange_rate';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'exchange_rate_id' => $this->integer()->notNull(),
            'rate' => $this->decimal(15, 2)->notNull(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(self::$fkERName, self::$tableName, 'exchange_rate_id', '{{%exchange_rate}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkERName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
