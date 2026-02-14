<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_near_items}}`.
 */
class m230711_111423_create_room_near_items_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_near_items}}', [
            'id' => $this->primaryKey(),
            'room_near_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_near_items}}');
    }
}
