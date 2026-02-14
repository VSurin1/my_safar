<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%seo_pages}}`.
 */
class m240530_213642_create_seo_pages_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%seo_pages}}', [
            'id' => $this->primaryKey(),
            'page' => $this->string(255)->notNull(),
            'page_title' => $this->string(255)->notNull(),
            'page_description' => $this->string(255)->notNull(),
            'page_keywords' => $this->string(255)->notNull(),
            'page_og_type' => $this->string(255)->notNull(),
            'page_og_title' => $this->string(255)->notNull(),
            'page_og_description' => $this->string(255)->notNull(),
            'page_og_url' => $this->string(255)->notNull(),
            'page_og_image' => $this->string(255)->notNull(),
            'page_og_site_name' => $this->string(255)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%seo_pages}}');
    }
}
