<?php

use yii\db\Migration;

/**
 * Class m231017_095805_add_column_tour_with_free_placement_to_tour_core_table
 */
class m231017_127565_create_tour_core_type_rooms_table extends Migration
{
    private static $tableName = '{{%tour_core_type_rooms}}';
    private static $fkTourName = 'fk-type_rooms-tour_core';
    private static $fkRoomTypePlacementName = 'fk-type_rooms-room_type_placement';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(self::$tableName, [
            'id' => $this->primaryKey(),
            'tour_id' => $this->integer()->notNull(),
            'room_id' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(self::$fkTourName, self::$tableName, 'tour_id', '{{%tour_core}}', 'id', 'CASCADE', 'CASCADE');
        $this->addForeignKey(self::$fkRoomTypePlacementName, self::$tableName, 'room_id', '{{%room_type_placement}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(self::$fkTourName, self::$tableName);
        $this->dropForeignKey(self::$fkRoomTypePlacementName, self::$tableName);
        $this->dropTable(self::$tableName);
    }

}
