<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_ticket_order_notes}}`.
 */
class m240314_114208_create_avia_ticket_order_notes_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_ticket_order_notes}}', [
            'id' => $this->primaryKey(),
            'avia_ticket_order_id' => $this->integer()->notNull(),
            'note' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_ticket_order_notes}}');
    }
}
