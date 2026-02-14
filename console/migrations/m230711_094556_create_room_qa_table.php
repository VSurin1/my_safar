<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_qa}}`.
 */
class m230711_094556_create_room_qa_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_qa}}', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'answer' => $this->text()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_qa}}');
    }
}
