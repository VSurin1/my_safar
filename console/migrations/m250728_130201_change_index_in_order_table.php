<?php

use yii\db\Migration;

/**
 * Class m250728_130201_change_index_in_order_table
 */
class m250728_130201_change_index_in_order_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Delete unique indexes
        $this->dropIndex('idx-user-whats_app-unique', 'user');
        $this->dropIndex('idx-user-whats_app_id-unique', 'user');
        $this->dropIndex('idx-user-telegram-unique', 'user');
        $this->dropIndex('idx-user-telegram_id-unique', 'user');

        // Add non-unique indexes
        $this->createIndex('idx-user-telegram', 'user', 'telegram');
        $this->createIndex('idx-user-telegram_id', 'user', 'telegram_id');
        $this->createIndex('idx-user-whats_app', 'user', 'whats_app');
        $this->createIndex('idx-user-whats_app_id', 'user', 'whats_app_id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Delete non-unique indexes
        $this->dropIndex('idx-user-telegram', 'user');
        $this->dropIndex('idx-user-telegram_id', 'user');
        $this->dropIndex('idx-user-whats_app', 'user');
        $this->dropIndex('idx-user-whats_app_id', 'user');

        // Add unique indexes
        $this->createIndex('idx-user-telegram-unique', 'user', 'telegram', true);
        $this->createIndex('idx-user-telegram_id-unique', 'user', 'telegram_id', true);
        $this->createIndex('idx-user-whats_app-unique', 'user', 'whats_app', true);
        $this->createIndex('idx-user-whats_app_id-unique', 'user', 'whats_app_id', true);
    }
}
