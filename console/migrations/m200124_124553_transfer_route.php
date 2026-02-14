<?php

use yii\db\Migration;

/**
 * Class m200124_124553_transfer_route
 */
class m200124_124553_transfer_route extends Migration
{
    private static $transferTableName = '{{%transfer}}';
    private static $tableName = '{{%transfer_route}}';
    private static $fkAirportName = 'fk-transfer-airport';
    private static $fkHotelName = 'fk-transfer-hotel';
    private static $fkTransferName = 'fk-transfer_route-transfer';
    private static $fkNAirportName = 'fk-transfer_route-airport';
    private static $fkNHotelName = 'fk-transfer_route-hotel';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey(self::$fkAirportName, self::$transferTableName);
        $this->dropForeignKey(self::$fkHotelName, self::$transferTableName);
        $this->dropColumn(self::$transferTableName, 'airport_id');
        $this->dropColumn(self::$transferTableName, 'hotel_id');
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

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTransferName, self::$tableName);
        $this->dropForeignKey(self::$fkNHotelName, self::$tableName);
        $this->dropForeignKey(self::$fkNAirportName, self::$tableName);
        $this->dropTable(self::$tableName);
        $this->addColumn(self::$transferTableName, 'airport_id', $this->integer()->notNull());
        $this->addColumn(self::$transferTableName, 'hotel_id', $this->integer()->notNull());
        $this->addForeignKey(self::$fkAirportName, self::$transferTableName, 'airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkHotelName, self::$transferTableName, 'hotel_id', '{{%hotel}}', 'id', 'CASCADE', 'CASCADE');
    }
}
