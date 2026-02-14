<?php

use yii\db\Migration;

/**
 * Class m200120_140159_plane_flight_places
 */
class m200120_140159_plane_flight_places extends Migration
{
    private static $tableName = '{{%plane_flight_place}}';
    private static $fkFlightName = 'fk-plane_flight_places-plane_flight';
    private static $fkPlaceClassName = 'fk-plane_flight_places-place_class';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'plane_flight_id' => $this->integer()->notNull(),
            'place_class_id' => $this->integer()->notNull(),
            'place_count' => $this->tinyInteger()->unsigned()->notNull(),
        ]);

        $this->addForeignKey(self::$fkFlightName, self::$tableName, 'plane_flight_id', '{{%plane_flight}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkPlaceClassName, self::$tableName, 'place_class_id', '{{%place_class}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkFlightName, self::$tableName);
        $this->dropForeignKey(self::$fkPlaceClassName, self::$tableName);
        $this->dropTable(self::$tableName);
    }
}
