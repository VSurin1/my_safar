<?php

use yii\db\Migration;

/**
 * Class m200309_102609_order_flight
 */
class m200309_102609_order_flight extends Migration
{
    private static $tableName = '{{%order_flight}}';
    private static $fkFlightPlaceName = 'fk-order_flight-flight_place';
    private static $fkOrderName = 'fk-order_flight-order';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%plane_flight_place}}', 'busy_place');
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'plane_flight_place_id' => $this->integer()->notNull(),
            'place_count' => $this->smallInteger()->unsigned()->notNull(),
        ]);

        $this->addForeignKey(self::$fkFlightPlaceName, self::$tableName, 'plane_flight_place_id', '{{%plane_flight_place}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkOrderName, self::$tableName, 'order_id', '{{%order}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->addColumn('{{%plane_flight_place}}', 'busy_place', $this->tinyInteger()->unsigned()->defaultValue(0)->notNull());
        $this->dropForeignKey(self::$fkFlightPlaceName, self::$tableName);
        $this->dropForeignKey(self::$fkOrderName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
