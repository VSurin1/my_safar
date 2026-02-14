<?php

use yii\db\Migration;

/**
 * Class m230818_164122_add_fields_hotel_room_table
 */
class m230818_164122_add_fields_hotel_room_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%hotel_room}}', 'slug', $this->text()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%hotel_room}}', 'slug');
    }

}
