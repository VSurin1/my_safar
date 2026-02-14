<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%hotel_room_params}}`.
 */
class m230707_111705_create_hotel_room_params_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%hotel_room_params}}', [
            'id' => $this->primaryKey(),
            'param_id' => $this->integer()->notNull(),
            'hotel_room_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%hotel_room_params}}');
    }
}
