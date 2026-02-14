<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order_note}}`.
 */
class m240219_110605_create_order_note_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%order_note}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'note' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%order_note}}');
    }
}
