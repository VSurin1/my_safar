<?php

use yii\db\Migration;

/**
 * Class m210310_090045_add_hotel_id_to_order_sletat
 */
class m210310_090045_add_hotel_id_to_order_sletat extends Migration
{
    private static $tableName = '{{%order_sletat}}';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'hotel_id', $this->integer()->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'hotel_id');
    }
}
