<?php

use yii\db\Migration;

/**
 * Handles adding columns to table `{{%main_page_content}}`.
 */
class m240527_184105_add_columns_to_main_page_content_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('main_page_content', 'main_title_first_part', $this->string(55));
        $this->addColumn('main_page_content', 'main_title_second_part', $this->string(55));
        $this->addColumn('main_page_content', 'main_title_third_part', $this->string(55));
        $this->addColumn('main_page_content', 'main_banner_image', $this->string(255));
        $this->addColumn('main_page_content', 'item1_image_after_slider', $this->string(255));
        $this->addColumn('main_page_content', 'item2_image_after_slider', $this->string(255));
        $this->addColumn('main_page_content', 'item3_image_after_slider', $this->string(255));
        $this->addColumn('main_page_content', 'item4_image_after_slider', $this->string(255));
        $this->addColumn('main_page_content', 'item5_image_after_slider', $this->string(255));
        $this->addColumn('main_page_content', 'item6_image_after_slider', $this->string(255));
        $this->addColumn('main_page_content', 'item7_image_after_slider', $this->string(255));
        $this->addColumn('main_page_content', 'video_background_image', $this->string(255));
        $this->addColumn('main_page_content', 'video_link', $this->string(255)->notNull());
        $this->addColumn('main_page_content', 'item1_image_after_video', $this->string(255));
        $this->addColumn('main_page_content', 'item2_image_after_video', $this->string(255));
        $this->addColumn('main_page_content', 'item3_image_after_video', $this->string(255));
        $this->addColumn('main_page_content', 'six_block_image', $this->string(255));
        $this->addColumn('main_page_content', 'seven_block_first_item_image', $this->string(255));
        $this->addColumn('main_page_content', 'seven_block_second_item_image', $this->string(255));
        $this->addColumn('main_page_content', 'seven_block_third_item_image', $this->string(255));
        $this->addColumn('main_page_content', 'eight_block_image', $this->string(255));
        $this->addColumn('main_page_content', 'five_block_desc', $this->string(255)->notNull()->after('item3_price_free'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('main_page_content', 'main_title_first_part');
        $this->dropColumn('main_page_content', 'main_title_second_part');
        $this->dropColumn('main_page_content', 'main_title_third_part');
        $this->dropColumn('main_page_content', 'main_banner_image');
        $this->dropColumn('main_page_content', 'item1_image_after_slider');
        $this->dropColumn('main_page_content', 'item2_image_after_slider');
        $this->dropColumn('main_page_content', 'item3_image_after_slider');
        $this->dropColumn('main_page_content', 'item4_image_after_slider');
        $this->dropColumn('main_page_content', 'item5_image_after_slider');
        $this->dropColumn('main_page_content', 'item6_image_after_slider');
        $this->dropColumn('main_page_content', 'item7_image_after_slider');
        $this->dropColumn('main_page_content', 'video_background_image');
        $this->dropColumn('main_page_content', 'video_link');
        $this->dropColumn('main_page_content', 'item1_image_after_video');
        $this->dropColumn('main_page_content', 'item2_image_after_video');
        $this->dropColumn('main_page_content', 'item3_image_after_video');
        $this->dropColumn('main_page_content', 'six_block_image');
        $this->dropColumn('main_page_content', 'seven_block_first_item_image');
        $this->dropColumn('main_page_content', 'seven_block_second_item_image');
        $this->dropColumn('main_page_content', 'seven_block_third_item_image');
        $this->dropColumn('main_page_content', 'eight_block_image');
        $this->dropColumn('main_page_content', 'five_block_desc');
    }
}
