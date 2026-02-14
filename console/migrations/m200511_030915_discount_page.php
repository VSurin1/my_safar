<?php

use yii\db\Migration;

/**
 * Class m200511_030915_discount_page
 */
class m200511_030915_discount_page extends Migration
{
    private static $tableName = '{{%discount_page}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'image' => $this->string()->notNull(),
            'date' => $this->date()->notNull(),
            'content' => 'LONGTEXT NOT NULL',
            'enable' => $this->boolean()->defaultValue(true)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::$tableName);
    }
}
