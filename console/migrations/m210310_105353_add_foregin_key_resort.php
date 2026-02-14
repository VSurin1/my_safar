<?php

use yii\db\Migration;

/**
 * Class m210310_105353_add_foregin_key_resort
 */
class m210310_105353_add_foregin_key_resort extends Migration
{
    private static $tableName = '{{%resort}}';
    private static $fkCountryName = 'fk-resort_id-country_id';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(self::$fkCountryName, self::$tableName, 'country_id', '{{%country}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkCountryName, self::$tableName);
    }
}
