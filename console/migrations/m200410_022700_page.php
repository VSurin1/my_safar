<?php

use yii\db\Migration;

/**
 * Class m200410_022700_page
 */
class m200410_022700_page extends Migration
{
    private static $tableName = '{{%page}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'slug' => $this->string()->notNull()->unique(),
            'title' => $this->string()->notNull(),
            'content' => 'LONGTEXT NOT NULL',
            'enable' => $this->boolean()->defaultValue(true)->notNull(),
            'deletable' => $this->boolean()->defaultValue(true)->notNull(),
            'editable' => $this->boolean()->defaultValue(true)->notNull(),
            'template' => $this->string()->defaultValue(null),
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
