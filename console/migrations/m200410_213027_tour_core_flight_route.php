<?php

use yii\db\Migration;

/**
 * Class m200410_213027_tour_core_flight_route
 */
class m200410_213027_tour_core_flight_route extends Migration
{
    private static $tableName = '{{%tour_core_flight_route}}';

    private static $fkTourName = 'fk-flight_route-tour_core';
    private static $fkFromName = 'fk-flight_route-from_airport';
    private static $fkToName = 'fk-flight_route-to_airport';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'from_airport_id' => $this->integer()->notNull(),
            'to_airport_id' => $this->integer()->notNull(),
            'relative_date_in_day' => $this->smallInteger()->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourName, self::$tableName, 'tour_id', '{{%tour_core}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkFromName, self::$tableName, 'from_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkToName, self::$tableName, 'to_airport_id', '{{%airport}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourName, self::$tableName);
        $this->dropForeignKey(self::$fkFromName, self::$tableName);
        $this->dropForeignKey(self::$fkToName, self::$tableName);

        $this->dropTable(self::$tableName);
    }
}
