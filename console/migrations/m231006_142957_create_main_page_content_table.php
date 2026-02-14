<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%main_page_content}}`.
 */
class m231006_142957_create_main_page_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%main_page_content}}', [
            'id' => $this->primaryKey(),
            'slider_title' => $this->string(255)->notNull(),
            'item1_after_slider' => $this->string(255)->notNull(),
            'item2_after_slider' => $this->string(255)->notNull(),
            'item3_after_slider' => $this->string(255)->notNull(),
            'item4_after_slider' => $this->string(255)->notNull(),
            'item5_after_slider' => $this->string(255)->notNull(),
            'item6_after_slider' => $this->string(255)->notNull(),
            'item7_after_slider' => $this->string(255)->notNull(),
            'video_title' => $this->string(255)->notNull(),
            'video_description' => $this->string(255)->notNull(),
            'item1_title_after_video' => $this->string(255)->notNull(),
            'item1_description_after_video' => $this->string(255)->notNull(),
            'item2_title_after_video' => $this->string(255)->notNull(),
            'item2_description_after_video' => $this->string(255)->notNull(),
            'item3_title_after_video' => $this->string(255)->notNull(),
            'item3_description_after_video' => $this->string(255)->notNull(),
            'title_faq' => $this->string(255)->notNull(),
            'title_free' => $this->string(255)->notNull(), 
            'item1_title_free' => $this->string(255)->notNull(),
            'item1_price_free' => $this->string(255)->notNull(),
            'item2_title_free' => $this->string(255)->notNull(),
            'item2_price_free' => $this->string(255)->notNull(),
            'item3_title_free' => $this->string(255)->notNull(),
            'item3_price_free' => $this->string(255)->notNull(),
            'title_before_airplane' => $this->string(255)->notNull(),
            'description_before_airplane' => $this->string(255)->notNull(),
            'title_after_airplane' => $this->string(255)->notNull(),
            'description_after_airplane' => $this->string(255)->notNull(),
            'airplane_item1_title' => $this->string(255)->notNull(),
            'airplane_item1_description' => $this->string(255)->notNull(),
            'airplane_item2_title' => $this->string(255)->notNull(),
            'airplane_item2_description' => $this->string(255)->notNull(),
            'airplane_item3_title' => $this->string(255)->notNull(),
            'airplane_item3_description' => $this->string(255)->notNull(),
            'title_economy' => $this->string(255)->notNull(),
            'description_economy' => $this->string(255)->notNull(),
            'title_after_economy' => $this->string(255)->notNull(),
            'description_after_economy' => $this->string(255)->notNull(),
            'message1_item1' => $this->string(255)->notNull(),
            'message2_item1' => $this->string(255)->notNull(),
            'message3_item1' => $this->string(255)->notNull(),
            'message1_item2' => $this->string(255)->notNull(),
            'message2_item2' => $this->string(255)->notNull(),
            'message1_item3' => $this->string(255)->notNull(),
            'message2_item3' => $this->string(255)->notNull(),
            'message3_item3' => $this->string(255)->notNull(),
            'message4_item3' => $this->string(255)->notNull(),
            'message1_item4' => $this->string(255)->notNull(),
            'message2_item4' => $this->string(255)->notNull(),
            'message3_item4' => $this->string(255)->notNull(),
            'message1_item5' => $this->string(255)->notNull(),
            'message2_item5' => $this->string(255)->notNull(),
            'message3_item5' => $this->string(255)->notNull(),
            'message1_item6' => $this->string(255)->notNull(),
            'message2_item6' => $this->string(255)->notNull(),
            'message3_item6' => $this->string(255)->notNull(),
            'message1_item7' => $this->string(255)->notNull(),
            'message2_item7' => $this->string(255)->notNull(),
            'message3_item7' => $this->string(255)->notNull(),
            'title_create_account' => $this->string(255)->notNull(),
            'description_create_account' => $this->string(255)->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%main_page_content}}');
    }
}
