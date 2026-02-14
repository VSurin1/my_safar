<?php

use yii\db\Migration;

/**
 * Class m200203_132144_drop_transfer_route
 */
class m200203_132144_drop_transfer_route extends Migration
{
    private static $transferTableName = '{{%transfer}}';
    private static $tableName = '{{%transfer_route}}';

    private static $fkFromAirportName = 'fk-transfer-from_airport';
    private static $fkFromHotelName = 'fk-transfer-from_hotel';
    private static $fkFromStationName = 'fk-transfer-from_station';

    private static $fkToAirportName = 'fk-transfer-to_airport';
    private static $fkToHotelName = 'fk-transfer-to_hotel';
    private static $fkToStationName = 'fk-transfer-to_station';

    private static $fkTransferName = 'fk-transfer_route-transfer';
    private static $fkNAirportName = 'fk-transfer_route-airport';
    private static $fkNHotelName = 'fk-transfer_route-hotel';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey(self::$fkTransferName, self::$tableName);
        $this->dropForeignKey(self::$fkNHotelName, self::$tableName);
        $this->dropForeignKey(self::$fkNAirportName, self::$tableName);
        $this->dropTable(self::$tableName);

        $this->addColumn(self::$transferTableName, 'from_airport_id', $this->integer());
        $this->addColumn(self::$transferTableName, 'from_hotel_id', $this->integer());
        $this->addColumn(self::$transferTableName, 'from_station_id', $this->integer());

        $this->addColumn(self::$transferTableName, 'to_airport_id', $this->integer());
        $this->addColumn(self::$transferTableName, 'to_hotel_id', $this->integer());
        $this->addColumn(self::$transferTableName, 'to_station_id', $this->integer());

        $this->addForeignKey(self::$fkFromAirportName, self::$transferTableName, 'from_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkFromHotelName, self::$transferTableName, 'from_hotel_id', '{{%hotel}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkFromStationName, self::$transferTableName, 'from_station_id', '{{%station}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkToAirportName, self::$transferTableName, 'to_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkToHotelName, self::$transferTableName, 'to_hotel_id', '{{%hotel}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkToStationName, self::$transferTableName, 'to_station_id', '{{%station}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkFromStationName, self::$transferTableName);
        $this->dropForeignKey(self::$fkFromAirportName, self::$transferTableName);
        $this->dropForeignKey(self::$fkFromHotelName, self::$transferTableName);
        $this->dropForeignKey(self::$fkToStationName, self::$transferTableName);
        $this->dropForeignKey(self::$fkToAirportName, self::$transferTableName);
        $this->dropForeignKey(self::$fkToHotelName, self::$transferTableName);
        $this->dropColumn(self::$transferTableName, 'from_airport_id');
        $this->dropColumn(self::$transferTableName, 'from_hotel_id');
        $this->dropColumn(self::$transferTableName, 'from_station_id');
        $this->dropColumn(self::$transferTableName, 'to_airport_id');
        $this->dropColumn(self::$transferTableName, 'to_hotel_id');
        $this->dropColumn(self::$transferTableName, 'to_station_id');
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'transfer_id' => $this->integer()->notNull(),
            'airport_id' => $this->integer(),
            'hotel_id' => $this->integer(),
            'sort' => $this->tinyInteger()->unsigned()->notNull(),
        ]);
        $this->addForeignKey(self::$fkTransferName, self::$tableName, 'transfer_id', self::$transferTableName, 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkNHotelName, self::$tableName, 'hotel_id', '{{%hotel}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkNAirportName, self::$tableName, 'airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
    }
}
