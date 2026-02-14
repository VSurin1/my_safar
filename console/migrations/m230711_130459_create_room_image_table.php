<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_image}}`.
 */
class m230711_130459_create_room_image_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_image}}', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'link' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_image}}');
    }
}
