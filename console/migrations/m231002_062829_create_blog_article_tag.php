<?php

use yii\db\Migration;

/**
 * Class m231002_062829_create_blog_article_tag
 */
class m231002_062829_create_blog_article_tag extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%blog_article_tag}}', [
            'article_id' => $this->integer()->notNull(),
            'tag_id' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%blog_article_tag}}');
    }

}
