<?php

use yii\db\Migration;

/**
 * Class m200227_142057_nutrition_table
 */
class m200227_142057_nutrition_table extends Migration
{
    private static $tableName = '{{%nutrition}}';
    private static $hotelRoomTableName = '{{%hotel_room}}';
    private static $fkHotelRoomName = 'fk-hotel_room-nutrition';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'abbr' => $this->string()->notNull()->unique(),
            'desc' => $this->string()->notNull(),
        ]);

        $this->addColumn(self::$hotelRoomTableName, 'nutrition_id', $this->integer());
        $this->addForeignKey(self::$fkHotelRoomName, self::$hotelRoomTableName, 'nutrition_id', self::$tableName, 'id', 'SET NULL', 'SET NULL');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkHotelRoomName, self::$hotelRoomTableName);
        $this->dropColumn(self::$hotelRoomTableName, 'nutrition_id');
        $this->dropTable(self::$tableName);
    }

}
