<?php

use yii\db\Migration;

/**
 * Class m200123_090653_hotel_room
 */
class m200123_090653_hotel_room extends Migration
{
    private static $tableName = '{{%hotel_room}}';
    private static $fkHotelName = 'fk-hotel_room-hotel';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'hotel_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'room_count' => $this->integer()->notNull(),
            'price' => $this->decimal(15, 2)->notNull(),
        ]);

        $this->addForeignKey(self::$fkHotelName, self::$tableName, 'hotel_id', '{{%hotel}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkHotelName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
