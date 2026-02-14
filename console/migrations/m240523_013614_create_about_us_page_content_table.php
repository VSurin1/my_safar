<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%about_us_page_content}}`.
 */
class m240523_013614_create_about_us_page_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%about_us_page_content}}', [
            'id' => $this->primaryKey(),
            'first_block_title_after_stars' => $this->string(255)->notNull(),
            'first_block_title_with_arrow' => $this->string(255)->notNull(),
            'first_block_main_title' => $this->string(255)->notNull(),
            'first_block_main_text' => $this->text()->notNull(),
            'first_block_first_card_title' => $this->string(255)->notNull(),
            'first_block_first_card_desc' => $this->string(255)->notNull(),
            'first_block_first_card_image' => $this->string(255),
            'first_block_second_card_title' => $this->string(255)->notNull(),
            'first_block_second_card_desc' => $this->string(255)->notNull(),
            'first_block_second_card_image' => $this->string(255),
            'first_block_third_card_title' => $this->string(255)->notNull(),
            'first_block_third_card_desc' => $this->string(255)->notNull(),
            'first_block_third_card_image' => $this->string(255),
            'first_block_four_card_title' => $this->string(255)->notNull(),
            'first_block_four_card_desc' => $this->string(255)->notNull(),
            'first_block_four_card_image' => $this->string(255),
            'first_block_image' => $this->string(255),
            'second_block_title_with_arrow' => $this->string(255)->notNull(),
            'second_block_main_title' => $this->string(255)->notNull(),
            'second_block_main_desc' => $this->string(255)->notNull(),
            'second_block_video_background_image' => $this->string(255),
            'second_block_video_link' => $this->string(255)->notNull(),
            'second_block_first_card_title' => $this->string(255)->notNull(),
            'second_block_first_card_desc' => $this->string(255)->notNull(),
            'second_block_second_card_title' => $this->string(255)->notNull(),
            'second_block_second_card_desc' => $this->string(255)->notNull(),
            'second_block_third_card_title' => $this->string(255)->notNull(),
            'second_block_third_card_desc' => $this->string(255)->notNull(),
            'second_block_four_card_title' => $this->string(255)->notNull(),
            'second_block_four_card_desc' => $this->string(255)->notNull(),
            'third_block_title_with_arrow' => $this->string(255)->notNull(),
            'third_block_main_title' => $this->string(255)->notNull(),
            'third_block_button_text' => $this->string(255)->notNull(),
            'third_block_image' => $this->string(255),
            'four_block_title_with_arrow' => $this->string(255)->notNull(),
            'four_block_main_title' => $this->string(255)->notNull(),
            'four_block_main_desc' => $this->string(255)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%about_us_page_content}}');
    }
}
