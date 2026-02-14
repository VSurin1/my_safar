<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%avia_luggages}}`.
 */
class m240308_233104_create_avia_luggages_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%avia_luggages}}', [
            'id' => $this->primaryKey(),
            'type' => "ENUM('hand', 'luggage', 'oversize') NOT NULL",
            'weight' => $this->decimal(10, 2)->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
            'deleted_at' => $this->timestamp()->null(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%avia_luggages}}');
    }
}
