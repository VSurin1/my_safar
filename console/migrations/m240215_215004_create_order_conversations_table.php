<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%order_conversations}}`.
 */
class m240215_215004_create_order_conversations_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%order_conversations}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'order_type' => "ENUM('transfer', 'tour', 'hotel', 'visa') NOT NULL",
            'user_id' => $this->integer()->notNull(),
            'is_admin' => $this->smallInteger()->defaultValue(1),
            'message' => $this->text()->notNull(),
            'status' => $this->smallInteger()->notNull()->defaultValue(1),
            'deleted_at' => $this->integer(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%order_conversations}}');
    }
}
