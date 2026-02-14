<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_direction_voucher_notes}}`.
 */
class m240319_140829_create_avia_direction_voucher_notes_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_direction_voucher_notes}}', [
            'id' => $this->primaryKey(),
            'avia_direction_id' => $this->integer()->notNull(),
            'note_text' => $this->text()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);

        $this->addForeignKey('fk_avia_direction_voucher_notes_direction_id', '{{%avia_direction_voucher_notes}}', 'avia_direction_id', '{{%avia_directions}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_direction_voucher_notes}}');
    }
}
