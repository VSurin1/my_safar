<?php

use yii\db\Migration;

/**
 * Class m200413_070708_tour_flight
 */
class m200413_070708_tour_flight extends Migration
{
    private static $tableName = '{{%tour_flight}}';
    private static $fkTourName = 'fk-tour_flight-tour_core';
    private static $fkTourCoreFlightRouteName = 'fk-tour_flight-tour_core_flight_route';


    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'tour_core_flight_route_id' => $this->integer()->notNull(),
            'place_ids' => $this->string()->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourName, self::$tableName, 'tour_id', '{{%tour}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkTourCoreFlightRouteName, self::$tableName, 'tour_core_flight_route_id', '{{%tour_core_flight_route}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourName, self::$tableName);
        $this->dropForeignKey(self::$fkTourCoreFlightRouteName, self::$tableName);

        $this->dropTable(self::$tableName);
    }
}
