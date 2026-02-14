<?php

use yii\db\Migration;

/**
 * Class m210127_052806_add_sletat_id_to_cities
 */
class m210127_052806_add_sletat_id_to_cities extends Migration
{
    private static $tableName = '{{%city}}';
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
        echo "m210127_052806_add_sletat_id_to_cities cannot be reverted.\n";

        return false;
    }
    */
}
