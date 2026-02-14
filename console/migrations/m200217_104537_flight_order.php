<?php

use yii\db\Migration;

/**
 * Class m200212_103139_create_order_flight
 */
class m200217_104537_flight_order extends Migration
{
    private static $tableName = '{{%order_flight}}';
    private static $fkFlightPlaceName = 'fk-order_flight-flight_place';
    private static $fkOrderName = 'fk-order_flight-order';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer(),
            'plane_flight_place_id' => $this->integer(),
            'total_price_source' => $this->decimal(15, 2)->notNull(),
            'price_source' => $this->decimal(15, 2)->notNull(),
            'class_title' => $this->string()->notNull(),
            'place_count' => $this->smallInteger(),
            'from_airport_title' => $this->string(),
            'to_airport_title' => $this->string(),
            'flight_number' => $this->smallInteger()->unsigned()->notNull(),
            'date_time' => $this->dateTime()->notNull(),
            'duration' => $this->time()->notNull(),
        ]);

        $this->addForeignKey(self::$fkFlightPlaceName, self::$tableName, 'plane_flight_place_id', '{{%plane_flight_place}}', 'id', 'SET NULL', 'CASCADE');
        $this->addForeignKey(self::$fkOrderName, self::$tableName, 'order_id', '{{%order}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkFlightPlaceName, self::$tableName);
        $this->dropForeignKey(self::$fkOrderName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
