<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_near}}`.
 */
class m230711_111412_create_room_near_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_near}}', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_near}}');
    }
}
