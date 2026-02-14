<?php

use yii\db\Migration;

/**
 * Class m230915_172848_add_tour_img_and_tour_description_column_to_tour_core_table
 */
class m230915_172848_add_tour_img_and_tour_description_column_to_tour_core_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%tour_core}}', 'tour_img', $this->text());
        $this->addColumn('{{%tour_core}}', 'tour_description', $this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropColumn('{{%tour_core}}', 'tour_img');
        $this->dropColumn('{{%tour_core}}', 'tour_description');
    }
}
