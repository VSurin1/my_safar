<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%footer_content}}`.
 */
class m250513_123908_add_social_columns_to_footer_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('footer_content', 'footer_youtube', $this->string()->notNull());
        $this->addColumn('footer_content', 'footer_telegram', $this->string()->notNull());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('footer_content', 'footer_youtube');
        $this->dropColumn('footer_content', 'footer_telegram');
    }
}
