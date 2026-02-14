<?php

use yii\db\Migration;

/**
 * Class m200420_193338_add_columns_2_tour_core
 */
class m200420_193338_add_columns_2_tour_core extends Migration
{
    private static $tableName = '{{%tour_core}}';
    private static $fkCountryName = 'fk-tour_core-from_country';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'from_country_id', $this->integer()->after('id'));
        $this->addForeignKey(self::$fkCountryName, self::$tableName, 'from_country_id', '{{%country}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkCountryName, self::$tableName);
        $this->dropColumn(self::$tableName, 'from_country_id');
    }
}
