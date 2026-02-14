<?php

use yii\db\Migration;

/**
 * Class m260126_111000_add_price_to_tour_core_type_rooms_table
 */
class m260126_111000_add_price_to_tour_core_type_rooms_table extends Migration
{
    private static $tableName = '{{%tour_core_type_rooms}}';

    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'price', $this->decimal(10, 2)->notNull()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'price');
    }
}
