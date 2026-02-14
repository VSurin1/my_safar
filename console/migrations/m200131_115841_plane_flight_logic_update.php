<?php

use yii\db\Migration;

/**
 * Class m200123_142702_plane_flight_point
 */
class m200131_115841_plane_flight_logic_update extends Migration
{
    private static $planeFlightTableName = '{{%plane_flight}}';
    private static $tableName = '{{%plane_flight_route}}';
    private static $fkFromName = 'fk-plane_flight-from_airport';
    private static $fkToName = 'fk-plane_flight-to_airport';
    private static $fkPlaneFlightName = 'fk-plane_flight_route-plane_flight';
    private static $fkAirportName = 'fk-plane_flight_route-airport';

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkFromName, self::$planeFlightTableName);
        $this->dropForeignKey(self::$fkToName, self::$planeFlightTableName);

        $this->dropColumn(self::$planeFlightTableName, 'from_airport_id');
        $this->dropColumn(self::$planeFlightTableName, 'to_airport_id');

        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'plane_flight_id' => $this->integer()->notNull(),
            'airport_id' => $this->integer()->notNull(),
            'sort' => $this->tinyInteger()->unsigned()->notNull(),
        ]);

        $this->addForeignKey(self::$fkPlaneFlightName, self::$tableName, 'plane_flight_id', self::$planeFlightTableName, 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkAirportName, self::$tableName, 'airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeUP()
    {
        $this->dropForeignKey(self::$fkPlaneFlightName, self::$tableName);
        $this->dropForeignKey(self::$fkAirportName, self::$tableName);

        $this->dropTable(self::$tableName);

        $this->addColumn(self::$planeFlightTableName, 'from_airport_id', $this->integer()->notNull());
        $this->addColumn(self::$planeFlightTableName, 'to_airport_id', $this->integer()->notNull());

        $this->addForeignKey(self::$fkFromName, self::$planeFlightTableName, 'from_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkToName, self::$planeFlightTableName, 'to_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
    }
}
