<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%colors}}`.
 */
class m240619_213651_create_colors_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('colors', [
            'id' => $this->primaryKey(),
            'first_highlighted_color' => $this->string(100),
            'background_first_highlighted_color' => $this->string(100),
            'second_highlighted_color' => $this->string(100),
            'first_title_in_main_page_color' => $this->string(100),
            'title_color' => $this->string(100),
            'svg_color' => $this->string(100),
        ]);

        $this->insert('colors', [
            'first_highlighted_color' => '#d53b48',
            'background_first_highlighted_color' => '213, 59, 72',
            'second_highlighted_color' => '#e46f6f',
            'first_title_in_main_page_color' => '#ffffff',
            'title_color' => '#000000',
            'svg_color' => '#d53b48',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('colors');
    }
}
