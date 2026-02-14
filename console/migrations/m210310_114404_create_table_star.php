<?php

use yii\db\Migration;

/**
 * Class m210310_114404_create_table_star
 */
class m210310_114404_create_table_star extends Migration
{
    private static $tableName = '{{%star}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'sletat_id' => $this->integer()->notNull(),
            'name' => $this->string()->notNull()
        ],'ENGINE MyISAM');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable(self::$tableName);
    }
}
