<?php

use yii\db\Migration;

/**
 * Class m200212_095036_basket
 */
class m200217_104404_order extends Migration
{
    private static $tableName = '{{%order}}';
    private static $fkUserName = 'fk-order-user';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer(),
            'email' => $this->string(),
            'verification_token' => $this->string()->defaultValue(null),
            'status' => $this->smallInteger(),
            'token' => $this->string(),
            'price_source' => $this->decimal(15, 2)->notNull(),
            'price' => $this->decimal(15, 2)->notNull(),
            'currency' => $this->string(3),
            'rate' => $this->decimal(15, 2)->notNull(),
            'comment' => $this->string(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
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