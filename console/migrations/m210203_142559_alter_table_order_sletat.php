<?php

use yii\db\Migration;

/**
 * Class m210203_142559_alter_table_order_sletat
 */
class m210203_142559_alter_table_order_sletat extends Migration
{
    private static $tableName = '{{%order_sletat}}';
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(self::$tableName, 'source_id', $this->integer()->defaultValue(null));
        $this->addColumn(self::$tableName, 'source_name', $this->string()->defaultValue(null));
        $this->addColumn(self::$tableName, 'hotel_image_url', $this->string(1024)->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn(self::$tableName, 'source_id');
        $this->dropColumn(self::$tableName, 'source_name');
        $this->dropColumn(self::$tableName, 'hotel_image_url');
    }
}
