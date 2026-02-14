<?php

use yii\db\Migration;

/**
 * Class m200121_132647_add_price_column_to_plane_flight
 */
class m200121_132647_add_price_column_to_plane_flight_places extends Migration
{
    private static $tableName = '{{%plane_flight_place}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'price', $this->smallInteger()->unsigned()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'price');
    }

}
