<?php

use yii\db\Migration;

/**
 * Class m200130_101235_add_country_code
 */
class m200130_101235_add_country_code extends Migration
{
    private static $tableName = '{{%country}}';
    private static $fkFromName = 'fk-country-language';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'code', $this->string(2));
        $this->addColumn(self::$tableName, 'language_id', $this->integer());
        $this->addCommentOnColumn(self::$tableName, 'code', 'ISO-3166 alpha-2');
        $this->addForeignKey(self::$fkFromName, self::$tableName, 'language_id', 'language', 'id', 'SET NULL', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkFromName, self::$tableName);
        $this->dropColumn(self::$tableName, 'code');
        $this->dropColumn(self::$tableName, 'language_id');
    }
}
