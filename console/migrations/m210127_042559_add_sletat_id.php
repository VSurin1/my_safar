<?php

use yii\db\Migration;

/**
 * Class m210127_042559_add_sletat_id
 */
class m210127_042559_add_sletat_id extends Migration
{
    private static $tableName = '{{%country}}';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'sletat_id', $this->integer()->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'sletat_id');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m210127_042559_add_sletat_id cannot be reverted.\n";

        return false;
    }
    */
}
