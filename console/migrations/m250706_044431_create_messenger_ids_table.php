<?php

use yii\db\Migration;

/**
 * Handles the creation of table `messenger_ids`.
 */
class m250706_044431_create_messenger_ids_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('messenger_ids', [
            'id' => $this->primaryKey(),
            'phone_number' => $this->string(100)->notNull(),
            'messenger_id' => $this->string(100)->null(),
            'messenger_type' => "ENUM('telegram', 'whatsapp') NOT NULL DEFAULT 'telegram'",
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->createIndex('idx-messenger_ids-created_at', 'messenger_ids', 'created_at');
        $this->createIndex('idx-messenger_ids-phone_number', 'messenger_ids', 'phone_number');
        $this->createIndex('idx-messenger_ids-messenger_type', 'messenger_ids', 'messenger_type');

        $this->createIndex(
            'idx-unique-messenger_id-type',
            'messenger_ids',
            ['messenger_id', 'messenger_type'],
            true
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-unique-messenger_id-type', 'messenger_ids');
        $this->dropTable('messenger_ids');
    }
}
