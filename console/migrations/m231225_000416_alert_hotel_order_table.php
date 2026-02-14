<?php

use yii\db\Migration;

/**
 * Class m231225_000416_alert_hotel_order_table
 */
class m231225_000416_alert_hotel_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('{{%hotel_order}}', 'rooms');

        $this->createTable('{{%hotel_order_rooms}}', [
            'id' => $this->primaryKey(),
            'hotel_order_id' => $this->integer()->notNull(),
            'hotel_room_id' => $this->integer()->notNull(),
            'person' => $this->integer()->notNull(),
        ]);

        $this->addForeignKey(
            'fk-hotel_order_rooms-hotel_order_id',
            'hotel_order_rooms',
            'hotel_order_id',
            'hotel_order',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('hotel_order_rooms');
        $this->addColumn('{{%hotel_order}}', 'rooms', 'JSON NOT NULL AFTER room_id');
    }
}
