<?php

use yii\db\Migration;

/**
 * Class m210310_115134_alter_table_hotel
 */
class m210310_115134_alter_table_hotel extends Migration
{
    private static $tableName = '{{%hotel}}';
    private static $fkResortName = 'fk-hotel_id-resort_id';
    private static $fkStarName = 'fk-hotel_id-star_id';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'sletat_id', $this->integer()->defaultValue(null));
        $this->addColumn(self::$tableName, 'resort_id', $this->integer()->defaultValue(null));
        $this->addColumn(self::$tableName, 'star_id', $this->integer()->defaultValue(null));
        $this->addColumn(self::$tableName, 'has_links', $this->tinyInteger(1)->notNull());

        $this->addForeignKey(self::$fkResortName, self::$tableName, 'resort_id', '{{%resort}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkStarName, self::$tableName, 'star_id', '{{%star}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'sletat_id');
        $this->dropColumn(self::$tableName, 'resort_id');
        $this->dropColumn(self::$tableName, 'star_id');
        $this->dropColumn(self::$tableName, 'has_links');

        $this->dropForeignKey(self::$fkResortName, self::$tableName);
        $this->dropForeignKey(self::$fkStarName, self::$tableName);
    }
}
