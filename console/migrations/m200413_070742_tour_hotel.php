<?php

use yii\db\Migration;

/**
 * Class m200413_070742_tour_hotel
 */
class m200413_070742_tour_hotel extends Migration
{
    private static $tableName = '{{%tour_hotel}}';

    private static $fkTourName = 'fk-tour_hotel-tour';
    private static $fkHotelName = 'fk-tour_hotel-hotel_room';
    private static $fkCoreHotelName = 'fk-tour_hotel-tour_core_hotel';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'hotel_room_id' => $this->integer()->notNull(),
            'tour_core_hotel_id' => $this->integer()->notNull(),
            'check_in_date' => $this->date()->notNull(),
            'number_of_nights' => $this->smallInteger()->notNull(),
            'number_of_rooms' => $this->smallInteger()->defaultValue(1)->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourName, self::$tableName, 'tour_id', '{{%tour}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkHotelName, self::$tableName, 'hotel_room_id', '{{%hotel_room}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkCoreHotelName, self::$tableName, 'tour_core_hotel_id', '{{%tour_core_hotel}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourName, self::$tableName);
        $this->dropForeignKey(self::$fkHotelName, self::$tableName);
        $this->dropForeignKey(self::$fkCoreHotelName, self::$tableName);

        $this->dropTable(self::$tableName);
    }
}
