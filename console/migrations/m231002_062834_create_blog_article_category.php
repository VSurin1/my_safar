<?php

use yii\db\Migration;

/**
 * Class m231002_062834_create_blog_article_category
 */
class m231002_062834_create_blog_article_category extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%blog_article_category}}', [
            'article_id' => $this->integer()->notNull(),
            'category_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%blog_article_category}}');
    }

}
