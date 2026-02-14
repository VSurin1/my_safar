<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%user}}`.
 */
class m250704_162708_add_columns_to_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user', 'passport_id', $this->string(50));
        $this->addColumn('user', 'whats_app', $this->string(50));
        $this->addColumn('user', 'whats_app_id', $this->string(50));
        $this->addColumn('user', 'telegram', $this->string(50));
        $this->addColumn('user', 'telegram_id', $this->string(50));

        $this->createIndex('idx-user-passport_id-unique', 'user', 'passport_id', true);
        $this->createIndex('idx-user-whats_app-unique', 'user', 'whats_app', true);
        $this->createIndex('idx-user-whats_app_id-unique', 'user', 'whats_app_id', true);
        $this->createIndex('idx-user-telegram-unique', 'user', 'telegram', true);
        $this->createIndex('idx-user-telegram_id-unique', 'user', 'telegram_id', true);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropIndex('idx-user-passport_id-unique', 'user');
        $this->dropIndex('idx-user-whats_app-unique', 'user');
        $this->dropIndex('idx-user-whats_app_id-unique', 'user');
        $this->dropIndex('idx-user-telegram-unique', 'user');
        $this->dropIndex('idx-user-telegram_id-unique', 'user');

        $this->dropColumn('user', 'passport_id');
        $this->dropColumn('user', 'whats_app');
        $this->dropColumn('user', 'whats_app_id');
        $this->dropColumn('user', 'telegram');
        $this->dropColumn('user', 'telegram_id');
    }
}
