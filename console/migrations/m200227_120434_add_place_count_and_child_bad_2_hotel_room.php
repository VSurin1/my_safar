<?php

use yii\db\Migration;

/**
 * Class m200227_120434_add_place_count_and_child_bad_2_hotel_room
 */
class m200227_120434_add_place_count_and_child_bad_2_hotel_room extends Migration
{
    private static $tableName = '{{%hotel_room}}';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'place_count', $this->smallInteger()->notNull()->defaultValue(0));
        $this->addColumn(self::$tableName, 'child_place_count', $this->smallInteger()->notNull()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'place_count');
        $this->dropColumn(self::$tableName, 'child_place_count');
    }
}
