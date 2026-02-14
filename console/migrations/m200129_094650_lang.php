<?php

use yii\db\Migration;

/**
 * Class m200129_094650_lang
 */
class m200129_094650_lang extends Migration
{
    private static $tableName = '{{%language}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'code' => $this->string(5)->notNull()->unique(),
            'title' => $this->string()->notNull()->unique(),
            'default_lang' => $this->boolean()->defaultValue(false)
        ]);

        $this->insert(self::$tableName, [
            'code' => 'ru',
            'title' => 'Русский',
            'default_lang' => true,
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
