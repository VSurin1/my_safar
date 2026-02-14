<?php

use yii\db\Migration;

/**
 * Class m200411_015829_tour_core_hotel
 */
class m200411_015829_tour_core_hotel extends Migration
{
    private static $tableName = '{{%tour_core_hotel}}';

    private static $fkTourName = 'fk-hotel-tour_core';
    private static $fkHotelName = 'fk-hotel-hotel_room';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'hotel_room_id' => $this->integer()->notNull(),
            'relative_check_in_date_in_day' => $this->smallInteger()->notNull(),
            'number_of_nights' => $this->smallInteger()->notNull(),
            'number_of_rooms' => $this->smallInteger()->defaultValue(1)->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourName, self::$tableName, 'tour_id', '{{%tour_core}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkHotelName, self::$tableName, 'hotel_room_id', '{{%hotel_room}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourName, self::$tableName);
        $this->dropForeignKey(self::$fkHotelName, self::$tableName);

        $this->dropTable(self::$tableName);
    }
}
