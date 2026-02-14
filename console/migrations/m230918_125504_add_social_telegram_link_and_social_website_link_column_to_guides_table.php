<?php

use yii\db\Migration;

/**
 * Class m230918_125504_add_social_telegram_link_and_social_website_link_column_to_guides_table
 */
class m230918_125504_add_social_telegram_link_and_social_website_link_column_to_guides_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%guides}}', 'social_telegram_link', $this->string(255)->notNull());
        $this->addColumn('{{%guides}}', 'social_website_link', $this->string(255)->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%guides}}', 'social_telegram_link');
        $this->dropColumn('{{%guides}}', 'social_website_link');
    }
}
