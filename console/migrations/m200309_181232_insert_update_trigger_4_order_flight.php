<?php

use yii\db\Migration;

/**
 * Class m200309_181232_insert_update_trigger_4_order_flight
 * need to prevent oversell ticket
 */
class m200309_181232_insert_update_trigger_4_order_flight extends Migration
{
    private static $events = [
        'before_insert_order_flight' => 'INSERT',
        'before_update_order_flight' => 'UPDATE',
    ];

    /**
     * {@inheritdoc}
     * SET GLOBAL log_bin_trust_function_creators = 1;
     */
    public function safeUp()
    {
        $tp = Yii::$app->db->tablePrefix;
        $orderFlightTableName = $tp . 'order_flight';
        $planeFlightPlaceTableName = $tp . 'plane_flight_place';

        foreach (self::$events as $name => $event) {
            $sql = <<<SQL
            CREATE TRIGGER `{$name}` BEFORE {$event} ON `{$orderFlightTableName}`
                FOR EACH ROW
                BEGIN
                    SET @freePlace := (SELECT (`{$planeFlightPlaceTableName}`.`place_count` - IFNULL(SUM(`{$orderFlightTableName}`.`place_count`), 0)) FROM `{$orderFlightTableName}` LEFT JOIN `{$planeFlightPlaceTableName}` ON `{$orderFlightTableName}`.`plane_flight_place_id`=`{$planeFlightPlaceTableName}`.`id` WHERE `plane_flight_place`.`id` = NEW.plane_flight_place_id GROUP BY `plane_flight_place`.`id`);
                    IF (NEW.place_count > @freePlace) THEN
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
    }
}
