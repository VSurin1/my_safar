<?php

use yii\db\Migration;

/**
 * Class m200123_101504_transfer
 */
class m200123_101504_transfer_type extends Migration
{
    private static $tableName = '{{%transfer_type}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull()->unique(),
            'place_count' => $this->tinyInteger()->unsigned()->notNull(),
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
