<?php

use yii\db\Migration;

/**
 * Class m200310_221801_order_hotel
 */
class m200310_221801_order_hotel extends Migration
{
    private static $events = [
        'before_insert_order_hotel' => 'INSERT',
        'before_update_order_hotel' => 'UPDATE',
    ];

    private static $tableName = '{{%order_hotel}}';
    private static $fkHotelRoomName = 'fk-order_hotel-hotel_room';
    private static $fkOrderName = 'fk-order_hotel-order';

    /**
     * {@inheritdoc}
     * SET GLOBAL log_bin_trust_function_creators = 1;
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'hotel_room_id' => $this->integer()->notNull(),
            'check_in_date' => $this->date()->notNull(),
            'check_out_date' => $this->date()->notNull(),
            'number_of_rooms' => $this->smallInteger()->unsigned()->notNull(),
        ]);
        $this->addForeignKey(self::$fkHotelRoomName, self::$tableName, 'hotel_room_id', '{{%hotel_room}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkOrderName, self::$tableName, 'order_id', '{{%order}}', 'id', 'CASCADE', 'CASCADE');

        $tp = Yii::$app->db->tablePrefix;
        $orderHotelTableName = $tp . 'order_hotel';
        $hotelRoomTableName = $tp . 'hotel_room';
        foreach (self::$events as $name => $event) {
            $freePlace = ($event == 'UPDATE' ? '(@freePlace + IFNULL(OLD.number_of_rooms, 0))' : '@freePlace');
            $sql = <<<SQL
            CREATE TRIGGER `{$name}` BEFORE {$event} ON `{$orderHotelTableName}`
                FOR EACH ROW
                BEGIN
                    SET @freePlace := (SELECT (`{$hotelRoomTableName}`.`room_count` - IFNULL(SUM(`{$orderHotelTableName}`.`number_of_rooms`), 0))    
                    FROM `{$hotelRoomTableName}`
                    LEFT JOIN `{$orderHotelTableName}` 
                    ON `{$orderHotelTableName}`.`hotel_room_id`=`{$hotelRoomTableName}`.`id` AND 
                    NEW.check_in_date <= `{$orderHotelTableName}`.check_out_date AND NEW.check_out_date >= `{$orderHotelTableName}`.check_in_date
                     WHERE `{$hotelRoomTableName}`.`id` = NEW.hotel_room_id GROUP BY `{$hotelRoomTableName}`.`id`);
                     SET @freePlace := {$freePlace};
                    IF (NEW.number_of_rooms > @freePlace) THEN
                        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'not enough places';
                    END IF;
                END;
            SQL;
            $this->execute($sql);
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        foreach (self::$events as $name => $event) {
            $this->execute('DROP TRIGGER `' . $name . '`');
        }

        $this->dropForeignKey(self::$fkHotelRoomName, self::$tableName);
        $this->dropForeignKey(self::$fkOrderName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}