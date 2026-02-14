<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_direction_marks}}`.
 */
class m240308_232034_create_avia_direction_marks_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_direction_marks}}', [
            'id' => $this->primaryKey(),
            'avia_direction_id' => $this->integer()->notNull(),
            'name' => $this->string()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);

        // Add foreign key
        $this->addForeignKey('fk_avia_direction_marks_direction_id', '{{%avia_direction_marks}}', 'avia_direction_id', '{{%avia_directions}}', 'id', 'CASCADE', 'CASCADE');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_direction_marks}}');
    }
}
