<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%agent_page_content}}`.
 */
class m240524_005043_create_agent_page_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%agent_page_content}}', [
            'id' => $this->primaryKey(),
            'first_block_title_with_arrow' => $this->string(255)->notNull(),
            'first_block_main_title' => $this->string(255)->notNull(),
            'first_block_first_tab_title' => $this->string(255)->notNull(),
            'first_block_first_tab_text' => $this->text()->notNull(),
            'first_block_second_tab_title' => $this->string(255)->notNull(),
            'first_block_second_tab_text' => $this->text()->notNull(),
            'first_block_third_tab_title' => $this->string(255)->notNull(),
            'first_block_third_tab_text' => $this->text()->notNull(),
            'first_block_first_mark_text' => $this->text()->notNull(),
            'first_block_second_mark_text' => $this->text()->notNull(),
            'first_block_third_mark_text' => $this->text()->notNull(),
            'first_block_four_mark_text' => $this->text()->notNull(),
            'first_block_text_button' => $this->string(100)->notNull(),
            'first_block_title_near_microphone' => $this->string(100)->notNull(),
            'first_block_text_near_microphone' => $this->string(100)->notNull(),
            'first_block_link_near_microphone' => $this->string(255)->notNull(),
            'first_block_image' => $this->string(255),
            'second_block_title_with_arrow' => $this->string(255)->notNull(),
            'second_block_main_title' => $this->string(255)->notNull(),
            'second_block_main_desc' => $this->text()->notNull(),
            'second_block_first_card_image' => $this->string(255),
            'second_block_first_card_title' => $this->string(255)->notNull(),
            'second_block_first_card_desc' => $this->text()->notNull(),
            'second_block_second_card_image' => $this->string(255),
            'second_block_second_card_title' => $this->string(255)->notNull(),
            'second_block_second_card_desc' => $this->text()->notNull(),
            'second_block_third_card_image' => $this->string(255),
            'second_block_third_card_title' => $this->string(255)->notNull(),
            'second_block_third_card_desc' => $this->text()->notNull(),
            'third_block_title_with_arrow' => $this->string(255)->notNull(),
            'third_block_main_title' => $this->string(255)->notNull(),
            'third_block_main_desc' => $this->text()->notNull(),
            'third_block_first_mark_title' => $this->string(255)->notNull(),
            'third_block_first_mark_desc' => $this->text()->notNull(),
            'third_block_second_mark_title' => $this->string(255)->notNull(),
            'third_block_second_mark_desc' => $this->text()->notNull(),
            'third_block_third_mark_title' => $this->string(255)->notNull(),
            'third_block_third_mark_desc' => $this->text()->notNull(),
            'third_block_button_text' => $this->string(100)->notNull(),
            'third_block_title_image' => $this->string(100)->notNull(),
            'third_block_desc_image' => $this->string(100)->notNull(),
            'third_block_image' => $this->string(255),
            'four_block_title_with_arrow' => $this->string(255)->notNull(),
            'four_block_main_title' => $this->string(255)->notNull(),
            'four_block_main_desc' => $this->text()->notNull(),
            'four_block_video_background_image' => $this->string(255),
            'four_block_video_link' => $this->string(255)->notNull(),
            'four_block_first_card_title' => $this->string(255)->notNull(),
            'four_block_first_card_desc' => $this->text()->notNull(),
            'four_block_second_card_title' => $this->string(255)->notNull(),
            'four_block_second_card_desc' => $this->text()->notNull(),
            'four_block_third_card_title' => $this->string(255)->notNull(),
            'four_block_third_card_desc' => $this->text()->notNull(),
            'four_block_four_card_title' => $this->string(255)->notNull(),
            'four_block_four_card_desc' => $this->text()->notNull(),
            'five_block_title_with_arrow' => $this->string(255)->notNull(),
            'five_block_main_title' => $this->string(255)->notNull(),
            'five_block_button_text' => $this->string(255)->notNull(),
            'five_block_image' => $this->string(255),
            'six_block_text_after_stars' => $this->string(255)->notNull(),
            'six_block_title_with_arrow' => $this->string(255)->notNull(),
            'six_block_main_title' => $this->string(255)->notNull(),
            'six_block_main_desc' => $this->text()->notNull(),
            'six_block_first_card_image' => $this->string(255),
            'six_block_first_card_title' => $this->string(255)->notNull(),
            'six_block_first_card_desc' => $this->text()->notNull(),
            'six_block_second_card_image' => $this->string(255),
            'six_block_second_card_title' => $this->string(255)->notNull(),
            'six_block_second_card_desc' => $this->text()->notNull(),
            'six_block_third_card_image' => $this->string(255),
            'six_block_third_card_title' => $this->string(255)->notNull(),
            'six_block_third_card_desc' => $this->text()->notNull(),
            'six_block_four_card_image' => $this->string(255),
            'six_block_four_card_title' => $this->string(255)->notNull(),
            'six_block_four_card_desc' => $this->text()->notNull(),
            'six_block_image' => $this->string(255),
            'seven_block_title_with_arrow' => $this->string(255)->notNull(),
            'seven_block_main_title' => $this->string(255)->notNull(),
            'seven_block_main_desc' => $this->text()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%agent_page_content}}');
    }
}
