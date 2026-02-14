<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%blog_settings}}`.
 */
class m231001_201638_create_blog_settings_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%blog_settings}}', [
            'id' => $this->primaryKey(),
            'type' => $this->integer()->notNull(),
            'title_page' => $this->string()->notNull(),
            'author' => $this->string()->notNull(),
            'desc' => $this->text(),
            'img' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%blog_settings}}');
    }
}
