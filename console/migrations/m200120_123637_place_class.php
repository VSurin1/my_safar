<?php

use yii\db\Migration;

/**
 * Class m200120_123637_place_class
 */
class m200120_123637_place_class extends Migration
{
    private static $tableName = '{{%place_class}}';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'sort' => $this->tinyInteger()->unsigned(),
            'title' => $this->string()->notNull()->unique(),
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
