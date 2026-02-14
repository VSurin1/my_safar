<?php

use yii\db\Migration;

/**
 * Class m210203_142920_create_table_source
 */
class m210203_142920_create_table_source extends Migration
{
    private static $tableName = '{{%source}}';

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
