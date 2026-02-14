<?php

use yii\db\Migration;

/**
 * Class m230918_141227_add_column_price_person_to_hotel_room_table
 */
class m230918_141227_add_column_price_person_to_hotel_room_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn(
            'hotel_room',
            'price_person',
            $this->decimal(15, 2)->defaultValue(0.00)->after('price')->notNull()
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('hotel_room', 'price_person');
    }

}
