<?php

use yii\db\Migration;

/**
 * Class m200123_102319_transfer
 */
class m200123_102319_transfer extends Migration
{
    private static $tableName = '{{%transfer}}';
    private static $fkTTName = 'fk-transfer-transfer_type';
    private static $fkAirportName = 'fk-transfer-airport';
    private static $fkHotelName = 'fk-transfer-hotel';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'transfer_type_id' => $this->integer()->notNull(),
            'airport_id' => $this->integer()->notNull(),
            'hotel_id' => $this->integer()->notNull(),
            'price' => $this->decimal(15, 2)->notNull(),
        ]);

        $this->addForeignKey(self::$fkTTName, self::$tableName, 'transfer_type_id', '{{%transfer_type}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkAirportName, self::$tableName, 'airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkHotelName, self::$tableName, 'hotel_id', '{{%hotel}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTTName, self::$tableName);
        $this->dropForeignKey(self::$fkAirportName, self::$tableName);
        $this->dropForeignKey(self::$fkHotelName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
