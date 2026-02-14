<?php

use yii\db\Migration;

/**
 * Class m210310_100848_create_table_resort
 */
class m210310_100848_create_table_resort extends Migration
{
    private static $tableName = '{{%resort}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'country_id' => $this->integer()->notNull(),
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
