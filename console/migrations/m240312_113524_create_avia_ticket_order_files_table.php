<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_ticket_order_files}}`.
 */
class m240312_113524_create_avia_ticket_order_files_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_ticket_order_files}}', [
            'id' => $this->primaryKey(),
            'avia_ticket_order_id' => $this->integer()->notNull(),
            'file' => $this->string()->notNull(),
            'title' => $this->string()->notNull(),
            'desc' => $this->string()->notNull()
        ]);

        $this->addForeignKey(
            'fk-avia_ticket_order_files-avia_ticket_order_id',
            '{{%avia_ticket_order_files}}',
            'avia_ticket_order_id',
            '{{%avia_ticket_orders}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey(
            'fk-avia_ticket_order_files-avia_ticket_order_id',
            '{{%avia_ticket_order_files}}'
        );

        $this->dropTable('{{%avia_ticket_order_files}}');
    }
}
