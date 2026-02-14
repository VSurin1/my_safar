<?php

use yii\db\Migration;

/**
 * Class m200213_123848_basket
 */
class m200213_123848_basket extends Migration
{
    private static $tableName = '{{%basket}}';
    private static $fkUserName = 'fk-basket-user';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'type' => $this->smallInteger()->notNull(),
            'data_source' => $this->text()->notNull(),
        ]);

        $this->addForeignKey(self::$fkUserName, self::$tableName, 'user_id', '{{%user}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkUserName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
