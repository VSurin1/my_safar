<?php

use yii\db\Migration;

/**
 * Class m231221_173204_add_column_rooms_to_hotel_order
 */
class m231221_173204_add_column_rooms_to_hotel_order extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%hotel_order}}', 'rooms', 'JSON NOT NULL AFTER room_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%hotel_order}}', 'rooms');
    }

}
