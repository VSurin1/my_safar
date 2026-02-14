<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%page_installment_content}}`.
 */
class m231010_155246_create_page_installment_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%page_installment_content}}', [
            'id' => $this->primaryKey(),
            'first_title_with_arrow' => $this->string(255)->notNull(),
            'title_first_block' => $this->string(255)->notNull(),
            'name_first_tab' => $this->string(255)->notNull(),
            'text_first_tab' => $this->text()->notNull(),
            'name_second_tab' => $this->string(255)->notNull(),
            'text_second_tab' => $this->text()->notNull(),
            'name_three_tab' => $this->string(255)->notNull(),
            'text_three_tab' => $this->text()->notNull(),
            'first_item_after_tabs' => $this->string(255)->notNull(),
            'second_item_after_tabs' => $this->string(255)->notNull(),
            'three_item_after_tabs' => $this->string(255)->notNull(),
            'title_consultation' => $this->string(255)->notNull(),
            'number_consultation' => $this->string(255)->notNull(),
            'second_title_with_arrow' => $this->string(255)->notNull(),
            'title_second_block' => $this->string(255)->notNull(),
            'description_second_block' => $this->string(255)->notNull(),
            'three_title_with_arrow' => $this->string(255)->notNull(),
            'title_three_block' => $this->string(255)->notNull(),
            'description_three_block' => $this->string(255)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%page_installment_content}}');
    }
}
