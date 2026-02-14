<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%room_advice_items}}`.
 */
class m230711_094543_create_room_qa_items_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%room_advice_items}}', [
            'id' => $this->primaryKey(),
            'room_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'icon' => $this->string()->null(),

        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%room_advice_items}}');
    }
}
