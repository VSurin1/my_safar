<?php

use yii\db\Migration;

/**
 * Class m200306_162228_add_order_item_table
 */
class m200306_162228_add_order_item_table extends Migration
{
    private static $tableName = '{{%order_item}}';
    private static $fkOrderName = 'fk-order_item-order';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'class' => $this->string()->notNull(),
            'data' => $this->text()->notNull(),
        ]);
        $this->addForeignKey(self::$fkOrderName, self::$tableName, 'order_id', '{{%order}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkOrderName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
