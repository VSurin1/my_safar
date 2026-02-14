<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%blog_article_content}}`.
 */
class m230928_155304_create_blog_article_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%blog_article_content}}', [
            'id' => $this->primaryKey(),
            'article_id' => $this->integer()->notNull(),
            'data' => $this->text(),
            'type' => $this->integer()->notNull(),
            'enabled' => $this->boolean()->defaultValue(true),
        ]);

        $this->addForeignKey(
            'fk_blog_article_content_article_id',
            '{{%blog_article_content}}',
            'article_id',
            '{{%blog_article}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%blog_article_content}}');
    }
}
