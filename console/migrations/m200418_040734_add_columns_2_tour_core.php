<?php

use yii\db\Migration;

/**
 * Class m200418_040734_add_columns_2_tour_core
 */
class m200418_040734_add_columns_2_tour_core extends Migration
{
    private static $tableName = '{{%tour_core}}';
    private static $fkCountryName = 'fk-tour_core-country';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'number_of_nights', $this->smallInteger()->notNull()->defaultValue(1));
        $this->addColumn(self::$tableName, 'country_id', $this->integer()->notNull()->after('id'));
        $this->addForeignKey(self::$fkCountryName, self::$tableName, 'country_id', '{{%country}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkCountryName, self::$tableName);
        $this->dropColumn(self::$tableName, 'number_of_nights');
        $this->dropColumn(self::$tableName, 'country_id');
    }
}
