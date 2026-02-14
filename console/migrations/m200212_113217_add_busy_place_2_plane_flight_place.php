<?php

use yii\db\Migration;

/**
 * Class m200212_113217_add_busy_place_2_plane_flight_place
 */
class m200212_113217_add_busy_place_2_plane_flight_place extends Migration
{
    private static $tableName = '{{%plane_flight_place}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'busy_place', $this->tinyInteger()->unsigned()->defaultValue(0)->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'busy_place');
    }
}
