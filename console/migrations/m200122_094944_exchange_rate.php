<?php

use yii\db\Migration;

/**
 * Class m200122_094944_exchange_rate
 */
class m200122_094944_exchange_rate extends Migration
{

    private static $tableName = '{{%exchange_rate}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'title' => $this->string()->unique()->notNull(),
            'rate' => $this->decimal(15, 2)->notNull(),
            'default_currency' => $this->boolean()->defaultValue(0)->notNull(),
        ]);

        $this->insert(self::$tableName, ['title' => 'USD', 'rate' => 1.00, 'default_currency' => true]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::$tableName);
    }

}
